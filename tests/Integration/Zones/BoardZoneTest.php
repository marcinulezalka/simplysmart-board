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

namespace Simplysmart\Board\Tests\Integration\Zones;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Polygon\Contracts\ZoneRegistry;
use Simplysmart\Polygon\Tests\Support\ZonePackageTestCase;
use Spatie\Permission\Models\Role;

/**
 * Strefa zespołu `board`: rejestracja strefy, logowanie kodem z e-maila i PIN-em, wejście gościa i role z pliku
 * instalacji paczki.
 */
class BoardZoneTest extends ZonePackageTestCase
{
    use RefreshDatabase;

    public function test_the_package_registers_the_board_zone(): void
    {
        $this->assertSame(BoardAccount::class, $this->app->make(ZoneRegistry::class)->get('board')->accountModel());
        $this->assertNotNull(config('auth.guards.board'));
        $this->assertStringEndsWith('/board/signin', route('board.auth.login'));
    }

    public function test_a_member_signs_in_with_an_email_code_and_pin_and_lands_on_the_dashboard(): void
    {
        $account = $this->zoneAccount('anna@example.com', 'Anna Kowalska');

        $this->signInCode($account);

        $this->followRedirects($this->post(route($this->zone()->routeName('auth.pin-setup.store')), ['pin' => self::PIN, 'pin_confirmation' => self::PIN]))
            ->assertOk()
            ->assertSee(text('board::layout.dashboard.title'));
    }

    public function test_a_guest_entering_the_zone_is_sent_to_the_login_screen(): void
    {
        $this->get('/board')->assertRedirect(route('board.auth.login'));
    }

    public function test_the_install_file_creates_the_team_roles(): void
    {
        $this->command('polygon:install')->assertSuccessful();

        foreach (['owner', 'manager', 'developer', 'support'] as $role) {
            $this->assertTrue(Role::query()->where('name', $role)->where('guard_name', 'board')->exists(), $role);
        }
    }
}
