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
use Simplysmart\Polygon\Contracts\ImapClient;
use Simplysmart\Polygon\Mail\Imap\ImapMessage;
use Simplysmart\Polygon\Mail\Imap\ImapSettings;
use Simplysmart\Polygon\Mail\Imap\ImapUnavailable;

/**
 * Klient IMAP testów: zwraca przygotowane wiadomości albo błąd skrzynki i zapisuje przeniesienia do archiwum.
 */
final class FakeMailboxClient implements ImapClient
{
    /** @var list<ImapMessage> */
    public array $mails = [];

    public ?string $error = null;

    /** @var array<string, list<int>> */
    public array $moved = [];

    public function check(ImapSettings $settings): void
    {
        if ($this->error !== null) {
            throw new ImapUnavailable($this->error);
        }
    }

    public function fetch(ImapSettings $settings, ?CarbonImmutable $since, int $limit, bool $newestFirst = false): array
    {
        $this->check($settings);

        return array_slice($this->mails, 0, $limit);
    }

    public function move(ImapSettings $settings, array $uids, string $folder): void
    {
        $this->moved[$folder] = [...$this->moved[$folder] ?? [], ...$uids];
    }
}
