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
use Illuminate\Support\Str;
use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Polygon\Database\ColumnNames;

/**
 * Dopisuje wiadomość do wątku zgłoszenia: kierunek, autor z zespołu albo adres nadawcy, treść, `message_id` maila
 * (wychodzącym nadaje go sam — `Message-ID` odpowiedzi) i chwila wysłania. `name` to początek treści.
 */
final readonly class TicketThread
{
    /** Długość nazwy wiadomości (początek treści). */
    public const int NAME_LENGTH = 80;

    public function add(Ticket $ticket, MessageDirection $direction, string $body, ?BoardAccount $author = null, ?string $senderEmail = null, ?string $messageId = null): TicketMessage
    {
        $body = trim($body);
        $message = new TicketMessage();
        $message->forceFill([
            Ticket::FOREIGN_KEY => $ticket->id,
            TicketMessage::DIRECTION => $direction,
            TicketMessage::AUTHOR_ID => $author?->getKey(),
            TicketMessage::SENDER_EMAIL => $senderEmail,
            TicketMessage::BODY => $body,
            TicketMessage::MESSAGE_ID => $messageId ?? ($direction === MessageDirection::Outgoing ? $this->messageId() : null),
            ColumnNames::NAME => Str::limit(Str::squish($body), self::NAME_LENGTH),
        ])->save();

        return $message;
    }

    public function markSent(TicketMessage $message, CarbonImmutable $at): void
    {
        $message->forceFill([TicketMessage::SENT_AT => $at])->save();
    }

    /**
     * Unikalny `Message-ID` odpowiedzi (bez nawiasów ostrych) w domenie aplikacji.
     */
    private function messageId(): string
    {
        $url = config('app.url');
        $host = is_string($url) ? parse_url($url, PHP_URL_HOST) : null;

        return Str::lower(Str::random(32)) . '@' . (is_string($host) && $host !== '' ? $host : 'board.localhost');
    }
}
