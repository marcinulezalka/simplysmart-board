<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/board.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Simplysmart\Board\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Simplysmart\Board\Enums\ProjectStatus;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\ProjectStage;
use Simplysmart\Board\Projects\ProjectData;
use Simplysmart\Board\Queries\TeamAccounts;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Http\RequestInput;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Queries\Contractors\ContractorSearch;

/**
 * Formularz projektu (C10): nazwa, kod, klient, opiekun, etap, terminy, budżet i stawka w złotych (zapis w groszach),
 * zespół, opis. Klient i konta po tokenach / id sprawdzane w organizacji kontekstu. Przycisk „Zapisz szkic”
 * (`draft=1`) zapisuje projekt jako szkic, „Utwórz projekt” — w toku; zmiana istniejącego projektu bierze stan z pola.
 */
final class ProjectRequest extends FormRequest
{
    public const string CLIENT = 'client';

    public const string MEMBERS = 'members';

    public const string DRAFT = 'draft';

    /** Najwyższa kwota w złotych (budżet i stawka). */
    public const int MAX_AMOUNT = 100_000_000;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ColumnNames::NAME => ['required', 'string', 'max:255'],
            Project::CODE => ['required', 'string', 'max:' . Project::CODE_MAX_LENGTH, 'regex:/^[A-Za-z0-9][A-Za-z0-9_-]*$/'],
            ColumnNames::STATUS => ['nullable', Rule::enum(ProjectStatus::class)],
            self::CLIENT => ['nullable', 'string'],
            ProjectStage::FOREIGN_KEY => ['nullable', 'integer', Rule::exists(ProjectStage::TABLE, ColumnNames::ID)->whereNull(ColumnNames::DELETED_AT)],
            Project::MANAGER_ID => ['nullable', 'integer'],
            self::MEMBERS => ['array'],
            self::MEMBERS . '.*' => ['integer'],
            Project::STARTS_ON => ['nullable', 'date'],
            Project::DUE_ON => ['nullable', 'date', 'after_or_equal:' . Project::STARTS_ON],
            Project::BUDGET => ['nullable', 'numeric', 'min:0', 'max:' . self::MAX_AMOUNT],
            Project::HOURLY_RATE => ['nullable', 'numeric', 'min:0', 'max:' . self::MAX_AMOUNT],
            Project::DESCRIPTION => ['nullable', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ColumnNames::NAME => text_data('board::' . Project::class, ColumnNames::NAME),
            Project::CODE => text_data('board::' . Project::class, Project::CODE),
            self::CLIENT => text_data('board::' . Project::class, Contractor::FOREIGN_KEY),
            Project::DUE_ON => text_data('board::' . Project::class, Project::DUE_ON),
        ];
    }

    /**
     * Klient i konta z innej organizacji to błąd pola, nie cichy zapis.
     *
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $context = $this->context();
                $organization = $context->organization();

                if ($this->clientId() === false) {
                    $validator->errors()->add(self::CLIENT, text('board::projects.client_unknown'));
                }

                $team = app(TeamAccounts::class);

                foreach (array_filter([$this->integer(Project::MANAGER_ID), ...$this->memberIds()]) as $accountId) {
                    if (! $team->includes($organization, $accountId)) {
                        $validator->errors()->add(self::MEMBERS, text('board::projects.member_unknown'));

                        return;
                    }
                }
            },
        ];
    }

    public function toProjectData(ProjectStatus $fallbackStatus): ProjectData
    {
        $clientId = $this->clientId();

        return new ProjectData(
            name: RequestInput::required($this, ColumnNames::NAME),
            code: RequestInput::required($this, Project::CODE),
            status: $this->boolean(self::DRAFT) ? ProjectStatus::Draft : (ProjectStatus::tryFrom($this->string(ColumnNames::STATUS)->value()) ?? $fallbackStatus),
            clientId: is_int($clientId) ? $clientId : null,
            stageId: $this->filled(ProjectStage::FOREIGN_KEY) ? $this->integer(ProjectStage::FOREIGN_KEY) : null,
            managerId: $this->filled(Project::MANAGER_ID) ? $this->integer(Project::MANAGER_ID) : null,
            startsOn: $this->date(Project::STARTS_ON)?->toImmutable(),
            dueOn: $this->date(Project::DUE_ON)?->toImmutable(),
            budget: $this->minor(Project::BUDGET),
            hourlyRate: $this->minor(Project::HOURLY_RATE),
            description: RequestInput::text($this, Project::DESCRIPTION),
            memberIds: $this->memberIds(),
        );
    }

    /**
     * Id klienta z tokenu: null — bez klienta, false — token spoza organizacji.
     */
    private function clientId(): int|false|null
    {
        $token = RequestInput::text($this, self::CLIENT);

        if ($token === null) {
            return null;
        }

        $client = app(ContractorSearch::class)->findByToken($this->context()->organization(), $token);

        return $client === null ? false : $client->id;
    }

    /**
     * @return list<int>
     */
    private function memberIds(): array
    {
        $members = $this->input(self::MEMBERS, []);

        return is_array($members) ? array_values(array_unique(array_map(static fn(mixed $id): int => is_numeric($id) ? (int) $id : 0, $members))) : [];
    }

    /**
     * Kwota w złotych z pola (przecinek albo kropka) w groszach; puste pole — null.
     */
    private function minor(string $field): ?int
    {
        $value = RequestInput::text($this, $field);

        return $value === null ? null : (int) round((float) str_replace(',', '.', $value) * 100);
    }

    private function context(): BoardContext
    {
        return app(BoardContext::class);
    }

    protected function prepareForValidation(): void
    {
        foreach ([Project::BUDGET, Project::HOURLY_RATE] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => str_replace([',', ' '], ['.', ''], $this->string($field)->value())]);
            }
        }
    }
}
