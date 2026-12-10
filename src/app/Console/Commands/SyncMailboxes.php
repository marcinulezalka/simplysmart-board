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
use Simplysmart\Board\Jobs\SyncMailboxJob;
use Simplysmart\Board\Models\Mailbox;

/**
 * Kolejkuje synchronizację każdej aktywnej skrzynki (harmonogram co `board.mail.sync_minutes` minut).
 */
final class SyncMailboxes extends Command
{
    protected $signature = 'board:mail:sync';

    protected $description = 'Kolejkuje synchronizację skrzynek IMAP strefy board';

    public function handle(): int
    {
        $query = Mailbox::query();
        $query->where('is_active', true);
        $mailboxes = $query->get();

        foreach ($mailboxes as $mailbox) {
            SyncMailboxJob::dispatch($mailbox->id);
        }

        $this->components->info('Skrzynki w kolejce: ' . $mailboxes->count() . '.');

        return self::SUCCESS;
    }
}
