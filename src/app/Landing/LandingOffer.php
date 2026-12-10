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
 * Cennik landingu sprzedażowego z konfiguracji `board.landing`: cena netto tokenu (`BOARD_TOKEN_PRICE`, zł za minutę
 * pracy), pakiety (`plans`: klucz => liczba tokenów, cena = tokeny × cena tokenu), wyróżniony pakiet i miesięczny koszt
 * etatu do porównania. Pakiet z wyceną indywidualną (Business) nie ma ceny — jest tylko w tekstach widoku.
 */
final readonly class LandingOffer
{
    public const int MINUTES_PER_HOUR = 60;

    private const string KEY = 'board.landing.';

    private const int CENTS = 100;

    public function __construct(private Repository $config) {}

    /** Cena netto tokenu w groszach; niepoprawna albo ujemna wartość — 0. */
    public function tokenPriceCents(): int
    {
        $price = $this->config->get(self::KEY . 'token_price');

        return is_numeric($price) ? max(0, (int) round((float) $price * self::CENTS)) : 0;
    }

    /** Cena netto tokenu w złotych. */
    public function tokenPrice(): float
    {
        return $this->tokenPriceCents() / self::CENTS;
    }

    /** Stawka netto za godzinę pracy w złotych. */
    public function hourlyRate(): float
    {
        return $this->tokenPriceCents() * self::MINUTES_PER_HOUR / self::CENTS;
    }

    /**
     * Pakiety w kolejności z konfiguracji; pomija wpisy bez dodatniej liczby tokenów.
     *
     * @return list<LandingPlan>
     */
    public function plans(): array
    {
        $featured = $this->config->string(self::KEY . 'featured_plan', '');
        $plans = [];

        foreach ($this->config->array(self::KEY . 'plans', []) as $key => $tokens) {
            if (! is_string($key) || ! is_int($tokens) || $tokens <= 0) {
                continue;
            }

            $plans[] = new LandingPlan($key, $tokens, $tokens * $this->tokenPriceCents(), $key === $featured);
        }

        return $plans;
    }

    /**
     * Miesięczny koszt etatu do porównania (zł) i jego równowartość w tokenach; null bez kosztu albo ceny tokenu.
     *
     * @return array{cost: int, tokens: int}|null
     */
    public function comparison(): ?array
    {
        $cost = $this->config->integer(self::KEY . 'comparison_monthly_cost', 0);
        $tokenPrice = $this->tokenPriceCents();

        if ($cost <= 0 || $tokenPrice === 0) {
            return null;
        }

        return ['cost' => $cost, 'tokens' => intdiv($cost * self::CENTS, $tokenPrice)];
    }
}
