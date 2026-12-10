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

namespace Simplysmart\Board\Enums;

/**
 * Stan zgłoszenia (kolumna `status` tabeli `board_tickets`, w miejsce stanu wiersza polygonu): nowe (bez osoby), w toku
 * (przypisane), czeka na klienta (po wysłanej odpowiedzi), rozwiązane. Etykiety: `board::enums.ticket_status.*`.
 */
enum TicketStatus: string
{
    case New = 'new';
    case Open = 'open';
    case Waiting = 'waiting';
    case Resolved = 'resolved';

    /** Parametr filtra listy zgłoszeń. */
    public const string PARAMETER = 'status';

    public function label(): string
    {
        return text('board::enums.ticket_status.' . $this->value);
    }

    /**
     * Ton plakietki stanu (klasa `bd-badge--<ton>`).
     */
    public function tone(): string
    {
        return match ($this) {
            self::New => 'brand',
            self::Open => 'neutral',
            self::Waiting => 'warning',
            self::Resolved => 'success',
        };
    }

    /**
     * Stany zgłoszeń, nad którymi zespół jeszcze pracuje (lista domyślna i kolejka SLA).
     *
     * @return list<self>
     */
    public static function unresolved(): array
    {
        return [self::New, self::Open, self::Waiting];
    }
}
