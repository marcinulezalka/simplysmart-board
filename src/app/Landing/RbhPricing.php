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

use Illuminate\Config\Repository;

/**
 * Cennik RBH landingu z konfiguracji `board.landing.rbh`: pakiety budżetu startowego (zł netto) i stawka za roboczogodzinę
 * malejąca liniowo od `rate_max` przy najmniejszym pakiecie do `rate_min` przy największym (poza zakresem — skrajna
 * stawka), suwak kalkulatora do `calculator_max`. Kalkulator landingu dostaje gotową tabelę kroków (`calculatorSteps()`), więc wzór jest tylko tutaj.
 */
final readonly class RbhPricing
{
    private const string KEY = 'board.landing.rbh.';

    public function __construct(private Repository $config) {}

    /**
     * Pakiety budżetu rosnąco; pomija wpisy niebędące dodatnią liczbą całkowitą.
     *
     * @return list<int>
     */
    public function packages(): array
    {
        $packages = array_values(array_filter($this->config->array(self::KEY . 'packages', []), static fn(mixed $budget): bool => is_int($budget) && $budget > 0));
        sort($packages);

        return $packages;
    }

    public function minBudget(): int
    {
        return $this->packages()[0] ?? 0;
    }

    public function maxBudget(): int
    {
        $packages = $this->packages();

        return $packages === [] ? 0 : $packages[array_key_last($packages)];
    }

    public function rateMin(): int
    {
        return max(1, $this->number('rate_min'));
    }

    public function rateMax(): int
    {
        return max($this->rateMin(), $this->number('rate_max'));
    }

    /** Stawka netto za RBH (zł) dla budżetu. */
    public function rateFor(int $budget): int
    {
        $min = $this->minBudget();
        $max = $this->maxBudget();

        if ($budget >= $max || $max === $min) {
            return $budget >= $max ? $this->rateMin() : $this->rateMax();
        }

        $ratio = max(0, $budget - $min) / ($max - $min);

        return (int) round($this->rateMax() - $ratio * ($this->rateMax() - $this->rateMin()));
    }

    /** Liczba roboczogodzin za budżet (zaokrąglona). */
    public function hoursFor(int $budget): int
    {
        return (int) round($budget / $this->rateFor($budget));
    }

    /** Górna granica suwaka kalkulatora (zł) — nie mniej niż największy pakiet. */
    public function calculatorMax(): int
    {
        return max($this->maxBudget(), $this->number('calculator_max'));
    }

    /** Pozycja pakietu, do którego należy budżet (0 — najmniejszy); poniżej najmniejszego — 0. */
    public function tierFor(int $budget): int
    {
        $tier = 0;

        foreach ($this->packages() as $index => $package) {
            if ($budget >= $package) {
                $tier = $index;
            }
        }

        return $tier;
    }

    /** Krok suwaka kalkulatora (zł). */
    public function step(): int
    {
        return max(1, $this->number('step'));
    }

    /**
     * Kroki kalkulatora od najmniejszego pakietu do górnej granicy suwaka: budżet => [stawka, RBH, pozycja pakietu].
     *
     * @return array<int, array{rate: int, hours: int, tier: int}>
     */
    public function calculatorSteps(): array
    {
        $steps = [];

        for ($budget = $this->minBudget(); $budget <= $this->calculatorMax() && $budget > 0; $budget += $this->step()) {
            $steps[$budget] = ['rate' => $this->rateFor($budget), 'hours' => $this->hoursFor($budget), 'tier' => $this->tierFor($budget)];
        }

        return $steps;
    }

    /** Liczba całkowita z klucza cennika (wartość z .env przychodzi jako tekst); brak albo nieliczba — 0. */
    private function number(string $key): int
    {
        $value = $this->config->get(self::KEY . $key);

        return is_numeric($value) ? (int) $value : 0;
    }
}
