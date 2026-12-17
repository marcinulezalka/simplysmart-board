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

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;
use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Models\InboxEntry;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Tickets\OpenTicket;
use Simplysmart\Board\Tickets\TicketData;
use Simplysmart\Board\Tickets\TicketThread;
use Simplysmart\Board\Tickets\TicketWorkflow;
use Simplysmart\Polygon\Mail\Imap\ImapMessage;
use Simplysmart\Polygon\Models\Organization;

/**
 * Import wiadomości ze skrzynki: ten sam mail (Message-ID, a bez niego skrót treści) trafia do systemu raz.
 * Odpowiedź w wątku rozpoznaje po `In-Reply-To` / `References` (Message-ID wiadomości zgłoszeń organizacji) albo po
 * numerze `[ZG-n]` w temacie i dopisuje ją do wątku zgłoszenia (oczekujące lub rozwiązane wraca do „w toku”),
 * z pominięciem filtrów skrzynki — to kontynuacja, nie nowe zgłoszenie. Inna wiadomość to nowy wątek: zawsze trafia
 * do dziennika Inbox (Models\InboxEntry, numer INB-n), a gdy pasuje do reguły filtra skrzynki (albo skrzynka nie ma
 * żadnej — Mail\Inbox\MatchMailboxFilters) — zakłada też zgłoszenie w jej kolejce z nadawcą jako zgłaszającym.
 */
final readonly class ImportIncomingMail
{
    private const string NUMBER_PATTERN = '/\[' . Ticket::NUMBER_PREFIX . '(\d+)\]/';

    public function __construct(
        private ConnectionInterface $db,
        private OpenTicket $open,
        private TicketThread $thread,
        private TicketWorkflow $workflow,
        private MatchMailboxFilters $filters,
        private OpenInboxEntry $inbox,
    ) {}

    /**
     * @return TicketMessage|InboxEntry|null Wiadomość wątku zgłoszenia albo wpis Inbox (bez dopasowania filtra);
     *                                        null — mail był już zaimportowany.
     */
    public function import(Mailbox $mailbox, ImapMessage $mail): TicketMessage|InboxEntry|null
    {
        $key = self::key($mail);

        if ($this->alreadyImported($key)) {
            return null;
        }

        $body = Str::limit(trim($mail->text) === '' ? text('board::mail.empty_body') : $mail->text, TicketMessage::BODY_MAX_LENGTH, '');

        try {
            return $this->db->transaction(function () use ($mailbox, $mail, $key, $body): TicketMessage|InboxEntry {
                $ticket = $this->thread($mailbox, $mail);

                if ($ticket instanceof Ticket) {
                    $message = $this->thread->add($ticket, MessageDirection::Incoming, $body, null, $mail->fromEmail, $key);
                    $this->workflow->requesterReplied($ticket);

                    return $message;
                }

                $subject = trim($mail->subject) === '' ? text('board::mail.no_subject') : trim($mail->subject);

                if (! $this->filters->matches($mailbox, $mail)) {
                    return $this->inbox->open($mailbox, $subject, $body, $mail->fromEmail, $key, receivedAt: $mail->sentAt);
                }

                $organization = Organization::query()->findOrFail($mailbox->organization_id);
                $ticket = $this->open->open($organization, new TicketData(
                    subject: Str::limit($subject, 255, ''),
                    body: $body,
                    queueId: $mailbox->queue_id,
                    requesterEmail: Str::limit($mail->fromEmail, 255, ''),
                    messageId: $key,
                ), at: $mail->sentAt);

                $this->inbox->open($mailbox, $subject, $body, $mail->fromEmail, $key, $ticket, $mail->sentAt);

                return $ticket->messages()->sole();
            });
        } catch (UniqueConstraintViolationException) {
            return null;
        }
    }

    /**
     * Mail już zaimportowany: albo jako wiadomość wątku zgłoszenia, albo jako wpis Inbox.
     */
    private function alreadyImported(string $key): bool
    {
        return TicketMessage::query()->where(TicketMessage::MESSAGE_ID, $key)->exists()
            || InboxEntry::query()->where(InboxEntry::MESSAGE_ID, $key)->exists();
    }

    /**
     * Zgłoszenie organizacji skrzynki, na które odpowiada mail; null — nowy wątek.
     */
    private function thread(Mailbox $mailbox, ImapMessage $mail): ?Ticket
    {
        $ids = array_values(array_filter([$mail->inReplyTo, ...$mail->references]));

        if ($ids !== []) {
            $query = Ticket::query();
            $query->where(Organization::FOREIGN_KEY, $mailbox->organization_id);
            $query->whereHas('messages', static fn($messages) => $messages->whereIn(TicketMessage::MESSAGE_ID, $ids));
            $ticket = $query->first();

            if ($ticket instanceof Ticket) {
                return $ticket;
            }
        }

        if (preg_match(self::NUMBER_PATTERN, $mail->subject, $match) !== 1) {
            return null;
        }

        $query = Ticket::query();
        $query->where(Organization::FOREIGN_KEY, $mailbox->organization_id)->where(Ticket::NUMBER, (int) $match[1]);

        return $query->first();
    }

    /**
     * Identyfikator do deduplikacji: `Message-ID`, a bez niego skrót nadawcy, chwili, tematu i treści — ten sam mail
     * pobrany drugi raz daje ten sam identyfikator.
     */
    private static function key(ImapMessage $mail): string
    {
        return $mail->messageId ?? sha1($mail->fromEmail . '|' . $mail->sentAt?->toIso8601String() . '|' . $mail->subject . '|' . $mail->text) . '@board.import';
    }
}
