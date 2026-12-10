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

namespace Simplysmart\Board\Import;

use Carbon\CarbonImmutable;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Simplysmart\Board\Enums\ProjectStatus;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Projects\ProjectData;
use Simplysmart\Board\Projects\SaveProject;
use Simplysmart\Polygon\Contractors\ContractorData;
use Simplysmart\Polygon\Contractors\SaveContact;
use Simplysmart\Polygon\Contractors\SaveContractor;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Rules\Nip;
use Throwable;

/**
 * Import danych startowych (decyzja D6) z wierszy CSV — jeden wiersz to klient z projektem (projekt opcjonalny).
 * Klienta szuka po NIP, potem po nazwie w organizacji, inaczej go zakłada (z osobą kontaktową, gdy podana); projekt
 * o istniejącym kodzie pomija, więc ponowny import tego samego pliku niczego nie dubluje. Cały plik idzie w jednej
 * transakcji: błąd któregokolwiek wiersza albo próba (`$dryRun`) wycofuje wszystko.
 *
 * Kolumny: `client` (wymagana), `nip`, `email`, `phone`, `city`, `contact`, `project_code`, `project_name`, `status`
 * (`ProjectStatus`, domyślnie `active`), `starts_on`, `due_on` (RRRR-MM-DD), `budget`, `hourly_rate` (zł).
 */
final readonly class ImportStartData
{
    public const array COLUMNS = ['client', 'nip', 'email', 'phone', 'city', 'contact', 'project_code', 'project_name', 'status', 'starts_on', 'due_on', 'budget', 'hourly_rate'];

    private const int GROSZE = 100;

    /** Kwota w złotych: cyfry ze spacjami tysięcy, grosze po przecinku albo kropce. */
    private const string MONEY_PATTERN = '/^\d[\d ]*([.,]\d{1,2})?$/';

    public function __construct(
        private ConnectionInterface $db,
        private SaveContractor $contractors,
        private SaveContact $contacts,
        private SaveProject $projects,
    ) {}

    /**
     * @param array<int, array<string, string>> $rows
     */
    public function import(Organization $organization, array $rows, bool $dryRun = false): ImportReport
    {
        $report = new ImportReport();

        foreach ($rows as $line => $row) {
            $error = $this->validate($row);

            if ($error !== null) {
                $report->errors[$line] = $error;
            }
        }

        if ($report->errors !== []) {
            return $report;
        }

        $this->db->beginTransaction();

        try {
            foreach ($rows as $row) {
                $this->row($organization, $row, $report);
            }
        } catch (Throwable $exception) {
            $this->db->rollBack();

            throw $exception;
        }

        $dryRun ? $this->db->rollBack() : $this->db->commit();

        return $report;
    }

    /**
     * @param array<string, string> $row
     */
    private function validate(array $row): ?string
    {
        $validator = Validator::make($row, [
            'client' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', new Nip()],
            'email' => ['nullable', 'email', 'max:255'],
            'project_code' => ['nullable', 'required_with:project_name', 'string', 'max:20'],
            'project_name' => ['nullable', 'required_with:project_code', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(ProjectStatus::class)],
            'starts_on' => ['nullable', 'date_format:Y-m-d'],
            'due_on' => ['nullable', 'date_format:Y-m-d'],
            'budget' => ['nullable', 'regex:' . self::MONEY_PATTERN],
            'hourly_rate' => ['nullable', 'regex:' . self::MONEY_PATTERN],
        ]);

        return $validator->fails() ? implode(' ', $validator->errors()->all()) : null;
    }

    /**
     * @param array<string, string> $row
     */
    private function row(Organization $organization, array $row, ImportReport $report): void
    {
        $client = $this->client($organization, $row, $report);
        $code = mb_strtoupper(self::value($row, 'project_code') ?? '');

        if ($code === '') {
            return;
        }

        $exists = Project::query()->where(Organization::FOREIGN_KEY, $organization->id)->where(Project::CODE, $code)->exists();

        if ($exists) {
            $report->projectsSkipped++;

            return;
        }

        $this->projects->save($organization, new ProjectData(
            name: (string) self::value($row, 'project_name'),
            code: $code,
            status: ProjectStatus::tryFrom((string) self::value($row, 'status')) ?? ProjectStatus::Active,
            clientId: $client->id,
            startsOn: self::date($row, 'starts_on'),
            dueOn: self::date($row, 'due_on'),
            budget: self::money($row, 'budget'),
            hourlyRate: self::money($row, 'hourly_rate'),
        ));
        $report->projectsCreated++;
    }

    /**
     * @param array<string, string> $row
     */
    private function client(Organization $organization, array $row, ImportReport $report): Contractor
    {
        $nip = self::value($row, 'nip') === null ? null : preg_replace('/\D/', '', (string) self::value($row, 'nip'));
        $query = Contractor::query();
        $query->where(Organization::FOREIGN_KEY, $organization->id);
        $query->where(static function ($match) use ($nip, $row): void {
            $match->where(ColumnNames::NAME, $row['client']);

            if ($nip !== null && $nip !== '') {
                $match->orWhere(Contractor::NIP, $nip);
            }
        });
        $client = $query->first();

        if ($client instanceof Contractor) {
            return $client;
        }

        $client = $this->contractors->save($organization, new ContractorData(
            name: $row['client'],
            nip: $nip === '' ? null : $nip,
            city: self::value($row, 'city'),
            email: self::value($row, 'email'),
            phone: self::value($row, 'phone'),
        ));
        $contact = self::value($row, 'contact');

        if ($contact !== null) {
            $this->contacts->save($client, $contact, null, self::value($row, 'phone'), self::value($row, 'email'), true);
        }

        $report->clientsCreated++;

        return $client;
    }

    /**
     * @param array<string, string> $row
     */
    private static function value(array $row, string $column): ?string
    {
        $value = trim($row[$column] ?? '');

        return $value === '' ? null : $value;
    }

    /**
     * @param array<string, string> $row
     */
    private static function date(array $row, string $column): ?CarbonImmutable
    {
        $value = self::value($row, $column);

        return $value === null ? null : (CarbonImmutable::createFromFormat('!Y-m-d', $value) ?: null);
    }

    /**
     * Kwota w złotych (przecinek albo kropka) jako grosze.
     *
     * @param array<string, string> $row
     */
    private static function money(array $row, string $column): ?int
    {
        $value = self::value($row, $column);

        return $value === null ? null : (int) round((float) str_replace([' ', ','], ['', '.'], $value) * self::GROSZE);
    }
}
