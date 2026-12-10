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

namespace Simplysmart\Board\Jobs;

use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Simplysmart\Board\Mail\Inbox\MailboxUnavailable;
use Simplysmart\Board\Mail\Inbox\SyncMailbox;
use Simplysmart\Board\Models\Mailbox;

/**
 * Synchronizacja jednej skrzynki na kolejce (z cronu — `board:mail:sync` — albo z przycisku „Synchronizuj teraz”);
 * jedna naraz na skrzynkę. Błąd skrzynki zostaje w `last_error`, zadanie nie jest ponawiane.
 */
final class SyncMailboxJob implements ShouldQueue, ShouldBeUnique
{
    use Queueable;

    public int $tries = 1;

    public int $uniqueFor = 600;

    public function __construct(
        public readonly int $mailboxId,
    ) {}

    public function uniqueId(): string
    {
        return (string) $this->mailboxId;
    }

    public function handle(SyncMailbox $sync): void
    {
        $mailbox = Mailbox::query()->find($this->mailboxId);

        if (! $mailbox instanceof Mailbox || ! $mailbox->is_active) {
            return;
        }

        try {
            $sync->sync($mailbox);
        } catch (MailboxUnavailable) {
            return;
        }
    }
}
