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

namespace Simplysmart\Board\Contracts;

use Carbon\CarbonImmutable;
use Simplysmart\Board\Mail\Inbox\IncomingMail;
use Simplysmart\Board\Mail\Inbox\MailboxUnavailable;
use Simplysmart\Board\Models\Mailbox;

/**
 * Klient skrzynki IMAP: test połączenia i pobranie wiadomości od chwili (bez oznaczania jako przeczytane). Wiązanie
 * domyślne: Mail\Inbox\WebklexMailboxClient; testy podstawiają własną implementację.
 */
interface MailboxClient
{
    /**
     * @throws MailboxUnavailable
     */
    public function check(Mailbox $mailbox): void;

    /**
     * @return list<IncomingMail> Od najstarszej, najwyżej $limit.
     *
     * @throws MailboxUnavailable
     */
    public function fetch(Mailbox $mailbox, CarbonImmutable $since, int $limit): array;
}
