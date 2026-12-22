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

namespace Simplysmart\Board\Tests\Integration;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Simplysmart\Board\Database\Seeders\ProjectStageSeeder;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Polygon\Database\Seeders\HeroOrganizationSeeder;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Tests\Support\ZonePackageTestCase;

/**
 * Baza testów ekranów strefy `board`: instalacja ról, słownik etapów, organizacja zespołu i zalogowane konto z rolą
 * w tej organizacji.
 */
abstract class BoardTestCase extends ZonePackageTestCase
{
    use RefreshDatabase;

    protected Organization $organization;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(HeroOrganizationSeeder::class);
        $this->command('polygon:install')->assertSuccessful();
        $this->seed(ProjectStageSeeder::class);
        $this->organization = $this->organization('Zespół');
    }

    /**
     * Konto z rolą strefy w organizacji testu, zalogowane z PIN-em.
     */
    protected function signInWithRole(string $role, string $email = 'anna@example.com', string $name = 'Anna Kowalska'): BoardAccount
    {
        $account = $this->zoneStaff($email, $name, [$this->organization->id => [$role]]);
        $this->signInCode($account);
        $this->post(route($this->zone()->routeName('auth.pin-setup.store')), ['pin' => self::PIN, 'pin_confirmation' => self::PIN]);

        return $account instanceof BoardAccount ? $account : throw new \LogicException('Konto spoza strefy board.');
    }
}
