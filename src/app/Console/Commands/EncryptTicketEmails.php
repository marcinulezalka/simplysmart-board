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
use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Database\ConnectionInterface;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;

/**
 * Szyfruje adresy zgłaszających i nadawców zapisane w bazie jawnie, sprzed szyfrowania (migracja
 * `encrypt_board_ticket_emails`), i uzupełnia ich indeksy ślepe. Adres już zaszyfrowany zostaje; komendę można
 * uruchamiać wielokrotnie. Całość w jednej transakcji.
 */
final class EncryptTicketEmails extends Command
{
    protected $signature = 'board:emails:encrypt';

    protected $description = 'Szyfruje jawne adresy e-mail zgłoszeń i wiadomości board i uzupełnia ich indeksy';

    public function handle(ConnectionInterface $db, Encrypter $encrypter): int
    {
        $count = $db->transaction(function () use ($db, $encrypter): int {
            $count = 0;

            foreach ([Ticket::class, TicketMessage::class] as $model) {
                foreach ($model::emailIndexes() as $column => $index) {
                    $count += $this->encrypt($db, $encrypter, $model::TABLE, $column, $index, $model::emailHash(...));
                }
            }

            return $count;
        });

        $this->components->info("Zaszyfrowane adresy: {$count}.");

        return self::SUCCESS;
    }

    /**
     * @param \Closure(?string): ?string $hash
     */
    private function encrypt(ConnectionInterface $db, Encrypter $encrypter, string $table, string $column, string $index, \Closure $hash): int
    {
        $count = 0;
        $rows = $db->table($table)->whereNotNull($column)->lockForUpdate()->get(['id', $column]);

        foreach ($rows as $row) {
            $value = $row->{$column};

            if (! is_string($value) || $this->isEncrypted($encrypter, $value)) {
                continue;
            }

            $db->table($table)->where('id', $row->id)->update([$column => $encrypter->encrypt($value, false), $index => $hash($value)]);
            $count++;
        }

        return $count;
    }

    private function isEncrypted(Encrypter $encrypter, string $value): bool
    {
        try {
            $encrypter->decrypt($value, false);

            return true;
        } catch (DecryptException) {
            return false;
        }
    }
}
