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

namespace Simplysmart\Board\Tickets;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Mail\Factory as MailFactory;
use Illuminate\Contracts\Mail\Mailer;
use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Mail\TicketReplyMail;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Polygon\Mail\NoreplyMailboxAccounts;
use Simplysmart\Polygon\Mail\OrganizationMailer;
use Simplysmart\Polygon\Models\Organization;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

/**
 * Odpowiedzi i notatki zespołu w wątku zgłoszenia. Odpowiedź trafia do wątku zawsze, a do zgłaszającego idzie mailem
 * przez mailer organizacji (Mail\OrganizationMailer polygonu, inaczej mailer domyślny) z adresem nadawcy jej skrzynki
 * „noreply”; nieudana wysyłka zostaje w wątku bez chwili wysłania i trafia do logu. Notatka nie wychodzi poza zespół.
 */
final readonly class TicketReplies
{
    public function __construct(
        private TicketThread $thread,
        private TicketWorkflow $workflow,
        private NoreplyMailboxAccounts $noreplyAccounts,
    ) {}

    /**
     * @return bool Czy odpowiedź wyszła mailem (false — brak adresu zgłaszającego albo błąd wysyłki).
     */
    public function reply(Ticket $ticket, BoardAccount $author, string $body, ?CarbonImmutable $at = null): bool
    {
        $at ??= CarbonImmutable::now();
        $message = $this->thread->add($ticket, MessageDirection::Outgoing, $body, $author);
        $this->workflow->replied($ticket, $at);

        if ($ticket->requester_email === null || ! $this->send($ticket, $message)) {
            return false;
        }

        $this->thread->markSent($message, $at);

        return true;
    }

    public function note(Ticket $ticket, BoardAccount $author, string $body): TicketMessage
    {
        return $this->thread->add($ticket, MessageDirection::Note, $body, $author);
    }

    private function send(Ticket $ticket, TicketMessage $message): bool
    {
        $organization = Organization::query()->findOrFail($ticket->organization_id);
        $account = $this->noreplyAccounts->of($organization);
        $mail = new TicketReplyMail($ticket, $message, $this->previousMessageIds($ticket, $message), $account?->from_address);

        try {
            $this->mailer($organization, $account !== null)->to($ticket->requester_email)->send($mail);
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return false;
        }

        return true;
    }

    /**
     * Mailer organizacji tylko, gdy jej skrzynka „noreply” nadpisuje SMTP — inaczej mailer domyślny.
     */
    private function mailer(Organization $organization, bool $overridesMail): Mailer
    {
        $mailer = $overridesMail ? app(OrganizationMailer::class)->mailerFor($organization) : null;

        return $mailer ?? app(MailFactory::class)->mailer();
    }

    /**
     * `Message-ID` wcześniejszych maili wątku (nagłówki `In-Reply-To` i `References`).
     *
     * @return list<string>
     */
    private function previousMessageIds(Ticket $ticket, TicketMessage $message): array
    {
        $ids = $ticket->messages()->whereKeyNot($message->id)->whereNotNull(TicketMessage::MESSAGE_ID)->orderBy('id')->pluck(TicketMessage::MESSAGE_ID)->all();

        return array_values(array_filter($ids, is_string(...)));
    }
}
