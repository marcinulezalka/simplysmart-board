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
use Simplysmart\Board\Contracts\MailboxClient;
use Simplysmart\Board\Models\Mailbox;

/**
 * Synchronizacja skrzynki: pobiera wiadomości od ostatniej synchronizacji (z zakładką `OVERLAP_HOURS` — duplikaty
 * odrzuca import; pierwsza synchronizacja sięga `board.mail.initial_days` dni), importuje je i zapisuje chwilę
 * synchronizacji albo błąd skrzynki.
 */
final readonly class SyncMailbox
{
    public const int OVERLAP_HOURS = 24;

    private const int ERROR_LENGTH = 500;

    public function __construct(
        private MailboxClient $client,
        private ImportIncomingMail $import,
        private Repository $config,
    ) {}

    /**
     * @return int Liczba zaimportowanych wiadomości.
     *
     * @throws MailboxUnavailable
     */
    public function sync(Mailbox $mailbox, ?CarbonImmutable $at = null): int
    {
        $at ??= CarbonImmutable::now();
        $since = $mailbox->last_synced_at?->subHours(self::OVERLAP_HOURS) ?? $at->subDays($this->config->integer('board.mail.initial_days', 7));

        try {
            $mails = $this->client->fetch($mailbox, $since, $this->config->integer('board.mail.batch', 100));
        } catch (MailboxUnavailable $exception) {
            $mailbox->forceFill([Mailbox::LAST_ERROR => Str::limit($exception->getMessage(), self::ERROR_LENGTH, '')])->save();

            throw $exception;
        }

        $imported = 0;

        foreach ($mails as $mail) {
            if ($this->import->import($mailbox, $mail) !== null) {
                $imported++;
            }
        }

        $mailbox->forceFill([Mailbox::LAST_SYNCED_AT => $at, Mailbox::LAST_ERROR => null])->save();

        return $imported;
    }
}
