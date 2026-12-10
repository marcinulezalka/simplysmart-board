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

/**
 * Wiadomość pobrana ze skrzynki IMAP (Contracts\MailboxClient → Mail\Inbox\ImportIncomingMail): nagłówki wątku
 * (`Message-ID`, `In-Reply-To`, `References` bez nawiasów ostrych), nadawca, temat, treść tekstowa i chwila wysłania.
 */
final readonly class IncomingMail
{
    /**
     * @param list<string> $references
     */
    public function __construct(
        public ?string $messageId,
        public string $fromEmail,
        public string $subject,
        public string $body,
        public ?CarbonImmutable $sentAt = null,
        public ?string $inReplyTo = null,
        public array $references = [],
        public ?string $fromName = null,
    ) {}

    /**
     * Identyfikator do deduplikacji: `Message-ID`, a bez niego skrót nadawcy, chwili, tematu i treści — ten sam mail
     * pobrany drugi raz daje ten sam identyfikator.
     */
    public function key(): string
    {
        return $this->messageId ?? sha1($this->fromEmail . '|' . $this->sentAt?->toIso8601String() . '|' . $this->subject . '|' . $this->body) . '@board.import';
    }
}
