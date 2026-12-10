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

namespace Simplysmart\Board\Console\Commands;

use Illuminate\Console\Command;
use RuntimeException;
use Simplysmart\Board\Import\CsvRows;
use Simplysmart\Board\Import\ImportStartData;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Organization;

/**
 * `board:import {plik} --organization=` — klienci i projekty z pliku CSV (Import\ImportStartData); `--dry-run`
 * sprawdza i liczy bez zapisu. Hasła do sejfu nie mają importu z pliku — wpisuje się je w sejfie.
 */
final class ImportStartDataCommand extends Command
{
    protected $signature = 'board:import {file : Plik CSV (UTF-8, separator ; albo ,)} {--organization= : Id albo nazwa organizacji} {--dry-run : Sprawdź bez zapisu}';

    protected $description = 'Importuje klientów i projekty strefy board z pliku CSV';

    public function handle(ImportStartData $import): int
    {
        $organization = $this->organization();

        if (! $organization instanceof Organization) {
            $this->components->error('Podaj istniejącą organizację: --organization=<id albo nazwa>.');

            return self::FAILURE;
        }

        try {
            $file = $this->argument('file');
            $rows = CsvRows::read(is_string($file) ? $file : '');
        } catch (RuntimeException $exception) {
            $this->components->error($exception->getMessage());

            return self::FAILURE;
        }

        $report = $import->import($organization, $rows, (bool) $this->option('dry-run'));

        foreach ($report->errors as $line => $error) {
            $this->components->error("Wiersz {$line}: {$error}");
        }

        if ($report->errors !== []) {
            return self::FAILURE;
        }

        $this->components->info(sprintf(
            '%sKlienci nowi: %d, projekty nowe: %d, pominięte (kod już jest): %d.',
            $this->option('dry-run') ? 'Próba bez zapisu. ' : '',
            $report->clientsCreated,
            $report->projectsCreated,
            $report->projectsSkipped,
        ));

        return self::SUCCESS;
    }

    private function organization(): ?Organization
    {
        $option = $this->option('organization');
        $value = is_scalar($option) ? trim((string) $option) : '';

        if ($value === '') {
            return null;
        }

        $query = Organization::query();

        return ctype_digit($value) ? $query->find((int) $value) : $query->where(ColumnNames::NAME, $value)->first();
    }
}
