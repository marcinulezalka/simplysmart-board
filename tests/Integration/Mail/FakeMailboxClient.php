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

namespace Simplysmart\Board\Tests\Integration\Mail;

use Carbon\CarbonImmutable;
use Simplysmart\Board\Contracts\MailboxClient;
use Simplysmart\Board\Mail\Inbox\IncomingMail;
use Simplysmart\Board\Mail\Inbox\MailboxUnavailable;
use Simplysmart\Board\Models\Mailbox;

/**
 * Skrzynka testowa: zwraca przygotowane wiadomości albo zgłasza ustawiony błąd.
 */
final class FakeMailboxClient implements MailboxClient
{
    /** @var list<IncomingMail> */
    public array $mails = [];

    public ?string $error = null;

    public function check(Mailbox $mailbox): void
    {
        if ($this->error !== null) {
            throw new MailboxUnavailable($this->error);
        }
    }

    public function fetch(Mailbox $mailbox, CarbonImmutable $since, int $limit): array
    {
        $this->check($mailbox);

        return array_slice($this->mails, 0, $limit);
    }
}
