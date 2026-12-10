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

namespace Simplysmart\Board\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Polygon\Mail\MailLogos;

/**
 * Odpowiedź zespołu do zgłaszającego: temat „[ZG-2041] temat”, treść odpowiedzi w layoucie maili polygonu z logo
 * organizacji, `Message-ID` wiadomości wątku i `In-Reply-To` / `References` wcześniejszych maili (odpowiedź klienta
 * wróci do tego zgłoszenia przy imporcie poczty). Wysyłka synchroniczna przez Tickets\TicketReplies — mailer
 * organizacji nie jest zarejestrowany, więc nie przeżyłby kolejki.
 */
final class TicketReplyMail extends Mailable
{
    /**
     * @param list<string> $references
     */
    public function __construct(
        public readonly Ticket $ticket,
        public readonly TicketMessage $reply,
        public readonly array $references = [],
        public readonly ?string $fromAddress = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->fromAddress === null ? null : new Address($this->fromAddress),
            subject: '[' . $this->ticket->reference() . '] ' . $this->ticket->name,
        );
    }

    public function headers(): Headers
    {
        $previous = $this->references === [] ? [] : [$this->references[array_key_last($this->references)]];

        return new Headers(
            messageId: $this->reply->message_id,
            references: $this->references,
            text: $previous === [] ? [] : ['In-Reply-To' => '<' . $previous[0] . '>'],
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'board::mail.ticket-reply',
            text: 'board::mail.text.ticket-reply',
            with: ['mailLogo' => app(MailLogos::class)->for($this->ticket->organization_id)],
        );
    }
}
