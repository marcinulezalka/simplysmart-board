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
 * Wynik formularza dopasowania (Landing\MatchAssessment): werdykt, priorytety współpracy (klucze tekstów
 * `board::landing.match.priorities.*`) i wybrany pakiet z jego stawką i liczbą RBH (null poniżej progu).
 */
final readonly class MatchResult
{
    public const string FIT = 'fit';

    public const string LOW_BUDGET = 'low_budget';

    public const string NO_FIT = 'no_fit';

    /**
     * @param list<string> $priorities
     */
    public function __construct(
        public string $verdict,
        public array $priorities,
        public ?int $budget,
        public ?int $rate,
        public ?int $hours,
    ) {}

    /**
     * Postać do sesji (flash) i z powrotem.
     *
     * @return array{verdict: string, priorities: list<string>, budget: int|null, rate: int|null, hours: int|null}
     */
    public function toArray(): array
    {
        return ['verdict' => $this->verdict, 'priorities' => $this->priorities, 'budget' => $this->budget, 'rate' => $this->rate, 'hours' => $this->hours];
    }
}
