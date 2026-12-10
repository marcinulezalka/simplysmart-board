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
use Simplysmart\Board\Landing\RbhPricing;

/**
 * Cennik RBH landingu: stawka malejąca liniowo między pakietami, liczba RBH za budżet, kroki kalkulatora i pominięte
 * błędne pakiety.
 */
class RbhPricingTest extends TestCase
{
    public function test_the_rate_falls_linearly_from_the_smallest_to_the_largest_package(): void
    {
        $pricing = $this->pricing([15000, 5000, 10000]);

        $this->assertSame([5000, 10000, 15000], $pricing->packages());
        $this->assertSame([260, 230, 200, 260, 200], [$pricing->rateFor(5000), $pricing->rateFor(10000), $pricing->rateFor(15000), $pricing->rateFor(1000), $pricing->rateFor(20000)]);
        $this->assertSame([19, 43, 75], [$pricing->hoursFor(5000), $pricing->hoursFor(10000), $pricing->hoursFor(15000)]);
    }

    public function test_calculator_steps_run_from_the_smallest_package_to_the_calculator_maximum(): void
    {
        $steps = $this->pricing([5000, 10000, 15000])->calculatorSteps();

        $this->assertSame(range(5000, 30000, 1000), array_keys($steps));
        $this->assertSame(['rate' => 230, 'hours' => 43, 'tier' => 1], $steps[10000]);
        $this->assertSame([0, 1, 2], [$steps[7000]['tier'], $steps[14000]['tier'], $steps[15000]['tier']]);
        $this->assertSame(['rate' => 200, 'hours' => 150, 'tier' => 2], $steps[30000]);
    }

    public function test_invalid_packages_are_skipped(): void
    {
        $pricing = $this->pricing([5000, 0, '10000', -1]);

        $this->assertSame([5000], $pricing->packages());
        $this->assertSame(200, $pricing->rateFor(5000));
    }

    /**
     * @param list<mixed> $packages
     */
    private function pricing(array $packages): RbhPricing
    {
        return new RbhPricing(new Repository(['board' => ['landing' => ['rbh' => ['packages' => $packages, 'rate_min' => 200, 'rate_max' => 260, 'step' => 1000, 'calculator_max' => 30000]]]]));
    }
}
