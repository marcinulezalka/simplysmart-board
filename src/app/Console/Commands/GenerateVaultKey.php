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
use Illuminate\Foundation\Application;
use Simplysmart\Board\Vault\VaultCipher;

/**
 * Zapisuje nowy klucz sejfu prosto do pliku `.env` środowiska (klucza nie wypisuje). Gdy klucz już jest, z `--force`
 * przenosi go do `BOARD_VAULT_PREVIOUS_KEY` — potem `board:vault:reencrypt` przepisuje wpisy na nowy klucz.
 */
final class GenerateVaultKey extends Command
{
    private const string KEY = 'BOARD_VAULT_KEY';

    private const string PREVIOUS_KEY = 'BOARD_VAULT_PREVIOUS_KEY';

    protected $signature = 'board:vault:key {--force : Zastąp istniejący klucz (stary trafia do BOARD_VAULT_PREVIOUS_KEY)}';

    protected $description = 'Zapisuje nowy klucz sejfu board w pliku .env bez wypisywania go';

    public function handle(Application $app): int
    {
        $path = $app->environmentFilePath();
        $contents = is_file($path) ? (string) file_get_contents($path) : '';
        $current = preg_match('/^' . self::KEY . '=(.+)$/m', $contents, $match) === 1 ? trim($match[1]) : '';

        if ($current !== '' && ! $this->option('force')) {
            $this->components->error('Klucz sejfu już jest; zmiana wymaga --force i potem board:vault:reencrypt.');

            return self::FAILURE;
        }

        $contents = $this->set($contents, self::KEY, VaultCipher::generateKey());

        if ($current !== '') {
            $contents = $this->set($contents, self::PREVIOUS_KEY, $current);
        }

        file_put_contents($path, $contents);
        $this->components->info($current === '' ? 'Klucz sejfu zapisany w .env.' : 'Nowy klucz sejfu zapisany; poprzedni w BOARD_VAULT_PREVIOUS_KEY — uruchom board:vault:reencrypt.');

        return self::SUCCESS;
    }

    private function set(string $contents, string $key, string $value): string
    {
        $line = $key . '=' . $value;

        if (preg_match('/^' . $key . '=.*$/m', $contents) === 1) {
            return (string) preg_replace('/^' . $key . '=.*$/m', str_replace(['\\', '$'], ['\\\\', '\\$'], $line), $contents);
        }

        return rtrim($contents, "\n") . ($contents === '' ? '' : "\n") . $line . "\n";
    }
}
