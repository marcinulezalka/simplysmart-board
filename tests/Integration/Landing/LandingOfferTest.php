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

namespace Simplysmart\Board\Tests\Integration\Landing;

use Illuminate\Config\Repository;
use PHPUnit\Framework\TestCase;
use Simplysmart\Board\Landing\LandingOffer;

/**
 * Cennik landingu z konfiguracji `board.landing`: ceny pakietów liczone z ceny tokenu, wyróżniony pakiet, pominięte
 * błędne wpisy i porównanie z kosztem etatu.
 */
class LandingOfferTest extends TestCase
{
    public function test_plan_prices_and_the_hourly_rate_follow_the_token_price(): void
    {
        $offer = $this->offer(['token_price' => '2.50', 'plans' => ['starter' => 120, 'pro' => 240], 'featured_plan' => 'pro']);

        [$starter, $pro] = $offer->plans();

        $this->assertSame(['starter', 120, 30000, false, 2], [$starter->key, $starter->tokens, $starter->netPriceCents, $starter->featured, $starter->hours()]);
        $this->assertSame(['pro', 60000, true], [$pro->key, $pro->netPriceCents, $pro->featured]);
        $this->assertSame(150.0, $offer->hourlyRate());
        $this->assertSame(2.5, $offer->tokenPrice());
    }

    public function test_invalid_plans_are_skipped_and_an_invalid_token_price_is_zero(): void
    {
        $offer = $this->offer(['token_price' => 'abc', 'plans' => ['starter' => 120, 'empty' => 0, 'text' => '240', 7 => 60]]);

        $this->assertSame(['starter'], array_map(static fn($plan): string => $plan->key, $offer->plans()));
        $this->assertSame(0, $offer->tokenPriceCents());
        $this->assertNull($offer->comparison());
    }

    public function test_the_comparison_converts_a_monthly_salary_into_tokens(): void
    {
        $this->assertSame(['cost' => 12000, 'tokens' => 4800], $this->offer(['token_price' => '2.50', 'comparison_monthly_cost' => 12000])->comparison());
        $this->assertNull($this->offer(['token_price' => '2.50', 'comparison_monthly_cost' => 0])->comparison());
    }

    /**
     * @param  array<string, mixed>  $landing
     */
    private function offer(array $landing): LandingOffer
    {
        return new LandingOffer(new Repository(['board' => ['landing' => $landing]]));
    }
}
