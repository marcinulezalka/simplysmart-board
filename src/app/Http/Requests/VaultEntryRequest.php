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
use Simplysmart\Board\Enums\VaultAccessLevel;
use Simplysmart\Board\Enums\VaultEntryKind;
use Simplysmart\Board\Http\Requests\Concerns\ResolvesTeamRecords;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\VaultEntry;
use Simplysmart\Board\Vault\VaultEntryData;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Http\RequestInput;

/**
 * Wpis sejfu: nazwa, projekt organizacji (token), rodzaj, login, sekret (wymagany przy nowym wpisie; puste przy
 * zmianie zostawia zapisany), adres, notatki i dostępy osób zespołu (`grants[id konta] = view|edit`, puste — bez
 * dostępu).
 */
final class VaultEntryRequest extends FormRequest
{
    use ResolvesTeamRecords;

    public const string PROJECT = 'project';

    public const string GRANTS = 'grants';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ColumnNames::NAME => ['required', 'string', 'max:255'],
            self::PROJECT => ['required', 'string'],
            VaultEntry::KIND => ['required', Rule::enum(VaultEntryKind::class)],
            VaultEntry::LOGIN => ['nullable', 'string', 'max:255'],
            VaultEntry::SECRET => [$this->isMethod('POST') ? 'required' : 'nullable', 'string', 'max:5000'],
            VaultEntry::URL => ['nullable', 'string', 'max:500'],
            VaultEntry::NOTES => ['nullable', 'string', 'max:10000'],
            self::GRANTS => ['array'],
            self::GRANTS . '.*' => ['nullable', Rule::enum(VaultAccessLevel::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $model = 'board::' . VaultEntry::class;

        return [
            ColumnNames::NAME => text_data($model, ColumnNames::NAME),
            self::PROJECT => text_data($model, Project::FOREIGN_KEY),
            VaultEntry::SECRET => text_data($model, VaultEntry::SECRET),
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled(self::PROJECT) && ! $this->projectFrom(self::PROJECT) instanceof Project) {
                    $validator->errors()->add(self::PROJECT, text('board::tickets.project_unknown'));
                }

                if (! $this->inTeam(array_keys($this->grants()))) {
                    $validator->errors()->add(self::GRANTS, text('board::projects.member_unknown'));
                }
            },
        ];
    }

    public function toEntryData(): VaultEntryData
    {
        $project = $this->projectFrom(self::PROJECT);

        return new VaultEntryData(
            name: RequestInput::required($this, ColumnNames::NAME),
            projectId: $project instanceof Project ? $project->id : 0,
            kind: VaultEntryKind::tryFrom($this->string(VaultEntry::KIND)->value()) ?? VaultEntryKind::Other,
            secret: $this->filled(VaultEntry::SECRET) ? $this->string(VaultEntry::SECRET)->value() : null,
            login: RequestInput::text($this, VaultEntry::LOGIN),
            url: RequestInput::text($this, VaultEntry::URL),
            notes: RequestInput::text($this, VaultEntry::NOTES),
            grants: $this->grants(),
        );
    }

    /**
     * @return array<int, VaultAccessLevel>
     */
    private function grants(): array
    {
        $grants = [];
        $input = $this->input(self::GRANTS, []);

        foreach (is_array($input) ? $input : [] as $accountId => $level) {
            $access = is_string($level) ? VaultAccessLevel::tryFrom($level) : null;

            if (is_numeric($accountId) && $access !== null) {
                $grants[(int) $accountId] = $access;
            }
        }

        return $grants;
    }
}
