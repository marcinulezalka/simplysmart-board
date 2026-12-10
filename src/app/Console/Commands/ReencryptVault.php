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
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\ConnectionInterface;
use Simplysmart\Board\Models\VaultEntry;
use Simplysmart\Board\Vault\VaultCipher;

/**
 * Przepisuje sekrety sejfu z klucza poprzedniego (`BOARD_VAULT_PREVIOUS_KEY`) na bieżący (`BOARD_VAULT_KEY`) w jednej
 * transakcji; wpis już zaszyfrowany bieżącym kluczem zostaje. Błąd odszyfrowania wycofuje całość.
 */
final class ReencryptVault extends Command
{
    protected $signature = 'board:vault:reencrypt';

    protected $description = 'Szyfruje wpisy sejfu board bieżącym kluczem (po zmianie BOARD_VAULT_KEY)';

    public function handle(VaultCipher $cipher, ConnectionInterface $db): int
    {
        $current = $cipher->encrypter();
        $previous = $cipher->encrypter('board.vault.previous_key');

        $count = $db->transaction(static function () use ($current, $previous): int {
            $count = 0;
            $query = VaultEntry::withTrashed();
            $query->lockForUpdate();

            foreach ($query->get() as $entry) {
                try {
                    $current->decryptString($entry->secret);

                    continue;
                } catch (DecryptException) {
                    $entry->forceFill([VaultEntry::SECRET => $current->encryptString($previous->decryptString($entry->secret))])->save();
                    $count++;
                }
            }

            return $count;
        });

        $this->components->info("Przepisane wpisy: {$count}. Usuń BOARD_VAULT_PREVIOUS_KEY z .env.");

        return self::SUCCESS;
    }
}
