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

use RuntimeException;
use SplFileObject;

/**
 * Wiersze pliku CSV jako tablice nagłówek => wartość: UTF-8 (BOM pomijany), separator `;` albo `,` rozpoznany
 * z nagłówka, nagłówki małymi literami, puste wiersze pomijane. Klucz wiersza to jego numer w pliku.
 */
final readonly class CsvRows
{
    /**
     * @return array<int, array<string, string>>
     *
     * @throws RuntimeException Gdy pliku nie da się otworzyć albo nie ma nagłówka.
     */
    public static function read(string $path): array
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException("Brak pliku {$path}.");
        }

        $file = new SplFileObject($path);
        $first = (string) $file->fgets();
        $first = str_starts_with($first, "\u{FEFF}") ? substr($first, 3) : $first;
        $separator = substr_count($first, ';') >= substr_count($first, ',') ? ';' : ',';
        $headers = array_map(static fn(?string $header): string => mb_strtolower(trim((string) $header)), str_getcsv(trim($first), $separator, '"', ''));

        if ($headers === ['']) {
            throw new RuntimeException('Plik nie ma nagłówka.');
        }

        $rows = [];
        $line = 1;

        while (! $file->eof()) {
            $raw = (string) $file->fgets();
            $line++;

            if (trim($raw) === '') {
                continue;
            }

            $values = array_map(static fn(?string $value): string => trim((string) $value), str_getcsv(rtrim($raw, "\r\n"), $separator, '"', ''));
            $rows[$line] = array_combine($headers, array_pad(array_slice($values, 0, count($headers)), count($headers), ''));
        }

        return $rows;
    }
}
