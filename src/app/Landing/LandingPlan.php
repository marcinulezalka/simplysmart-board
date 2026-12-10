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

namespace Simplysmart\Board\Landing;

/**
 * Pakiet tokenów z cennika landingu (Landing\LandingOffer): klucz tekstów `board::landing.plans.<key>.*`, liczba
 * tokenów (1 token = 1 minuta pracy zespołu) i cena netto w groszach.
 */
final readonly class LandingPlan
{
    public function __construct(
        public string $key,
        public int $tokens,
        public int $netPriceCents,
        public bool $featured,
    ) {}

    /** Cena netto w złotych do local_money(). */
    public function netPrice(): float
    {
        return $this->netPriceCents / 100;
    }

    /** Liczba pełnych godzin pracy zespołu w pakiecie. */
    public function hours(): int
    {
        return intdiv($this->tokens, LandingOffer::MINUTES_PER_HOUR);
    }
}
