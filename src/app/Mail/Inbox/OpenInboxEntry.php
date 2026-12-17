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
use Illuminate\Support\Str;
use Simplysmart\Board\Models\InboxEntry;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Organization;

/**
 * Zakłada wpis dziennika Inbox dla nowego wątku maila: kolejny numer w organizacji (z blokadą, także po usuniętych —
 * jak Tickets\OpenTicket), `ticket_id` zgłoszenia, gdy mail od razu je założył (null — czeka na ręczną decyzję).
 * Wołać w transakcji importu (Mail\Inbox\ImportIncomingMail).
 */
final readonly class OpenInboxEntry
{
    /** Pierwszy numer wpisu Inbox organizacji. */
    public const int FIRST_NUMBER = 1;

    /** Najdłuższy zapisany temat. */
    private const int SUBJECT_MAX_LENGTH = 255;

    public function open(Mailbox $mailbox, string $subject, string $body, ?string $senderEmail, ?string $messageId, ?Ticket $ticket = null, ?CarbonImmutable $receivedAt = null): InboxEntry
    {
        $subject = Str::limit(trim($subject), self::SUBJECT_MAX_LENGTH, '');

        $entry = new InboxEntry();
        $entry->forceFill([
            Organization::FOREIGN_KEY => $mailbox->organization_id,
            Mailbox::FOREIGN_KEY => $mailbox->id,
            InboxEntry::NUMBER => $this->nextNumber($mailbox->organization_id),
            Ticket::FOREIGN_KEY => $ticket?->id,
            InboxEntry::SENDER_EMAIL => $senderEmail,
            InboxEntry::SUBJECT => $subject,
            InboxEntry::BODY => trim($body),
            InboxEntry::MESSAGE_ID => $messageId,
            InboxEntry::RECEIVED_AT => $receivedAt ?? CarbonImmutable::now(),
            ColumnNames::NAME => $subject === '' ? text('board::inbox.no_subject') : $subject,
        ])->save();

        return $entry;
    }

    /**
     * Kolejny numer wpisu Inbox organizacji (od FIRST_NUMBER); wołać w transakcji.
     */
    private function nextNumber(int $organizationId): int
    {
        $last = InboxEntry::withTrashed()->where(Organization::FOREIGN_KEY, $organizationId)->lockForUpdate()->max(InboxEntry::NUMBER);

        return is_numeric($last) ? (int) $last + 1 : self::FIRST_NUMBER;
    }
}
