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

namespace Simplysmart\Board\Mail\Inbox;

use Carbon\CarbonImmutable;
use Illuminate\Config\Repository;
use Illuminate\Support\Str;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Polygon\Contracts\ImapClient;
use Simplysmart\Polygon\Mail\Imap\ImapUnavailable;

/**
 * Synchronizacja skrzynki: pobiera wiadomości od ostatniej synchronizacji (z zakładką `OVERLAP_HOURS` — duplikaty
 * odrzuca import; pierwsza synchronizacja sięga `board.mail.initial_days` dni) przez Contracts\ImapClient polygonu,
 * importuje je, przenosi przetworzone do katalogu archiwum skrzynki (gdy ustawiony — skrzynka nie trzyma drugiej
 * kopii) i zapisuje chwilę synchronizacji albo błąd skrzynki.
 */
final readonly class SyncMailbox
{
    public const int OVERLAP_HOURS = 24;

    public function __construct(
        private ImapClient $client,
        private ImportIncomingMail $import,
        private Repository $config,
    ) {}

    /**
     * @return int Liczba zaimportowanych wiadomości.
     *
     * @throws ImapUnavailable
     */
    public function sync(Mailbox $mailbox, ?CarbonImmutable $at = null): int
    {
        $at ??= CarbonImmutable::now();
        $since = $mailbox->last_synced_at?->subHours(self::OVERLAP_HOURS) ?? $at->subDays($this->config->integer('board.mail.initial_days', 7));

        $settings = $mailbox->imapSettings();

        try {
            $mails = $this->client->fetch($settings, $since, $this->config->integer('board.mail.batch', 100));
            $imported = 0;

            foreach ($mails as $mail) {
                if ($this->import->import($mailbox, $mail) !== null) {
                    $imported++;
                }
            }

            if ($mailbox->archive_folder !== null && $mailbox->archive_folder !== '') {
                $this->client->move($settings, array_map(static fn($mail): int => $mail->uid, $mails), $mailbox->archive_folder);
            }
        } catch (ImapUnavailable $exception) {
            $mailbox->forceFill([Mailbox::LAST_ERROR => Str::limit($exception->getMessage(), Mailbox::ERROR_LENGTH, '')])->save();

            throw $exception;
        }

        $mailbox->forceFill([Mailbox::LAST_SYNCED_AT => $at, Mailbox::LAST_ERROR => null])->save();

        return $imported;
    }
}
