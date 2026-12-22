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
use Illuminate\Support\Facades\Mail;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Polygon\Database\Seeders\HeroOrganizationSeeder;
use Simplysmart\Polygon\Contracts\ZoneRegistry;
use Simplysmart\Polygon\Mail\LoginCodeMail;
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
            ->assertSee(text('board::layout.sections.dashboard.label'))
            ->assertSee('<body class="bd-body">', false)
            ->assertSee('class="bd-sidebar"', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_the_sign_in_screens_use_the_moderngrad_theme_of_the_package_instead_of_polygons_material_design(): void
    {
        $this->get(route('board.auth.login'))
            ->assertOk()
            ->assertSee('/vendor/board/build/', false)
            ->assertDontSee('/vendor/polygon/build/', false)
            ->assertSee('class="bd-sign-in__card"', false)
            ->assertSee(text('board::auth.login_intro.board'));

        $this->get(route('board.auth.forgot-pin'))->assertOk()->assertSee('class="bd-sign-in__card"', false);
    }

    public function test_the_theme_accent_from_the_configuration_is_set_on_the_document(): void
    {
        $this->get(route('board.auth.login'))->assertOk()->assertSee('data-accent="violet"', false);

        config(['board.theme.accent' => 'green']);
        $this->get(route('board.auth.login'))->assertOk()->assertSee('data-accent="green"', false);

        config(['board.theme.accent' => 'unknown']);
        $this->get(route('board.auth.login'))->assertOk()->assertSee('data-accent="violet"', false);
    }

    public function test_the_code_and_pin_setup_screens_are_shown_in_the_moderngrad_theme(): void
    {
        $account = $this->zoneAccount('anna@example.com', 'Anna Kowalska');

        Mail::fake();
        $this->post(route('board.auth.login.store'), ['email' => $account->emailAddress()]);
        $this->get(route('board.auth.code'))->assertOk()->assertSee('class="bd-input bd-input--code"', false);

        $code = '';
        Mail::assertSent(LoginCodeMail::class, function (LoginCodeMail $mail) use (&$code): bool {
            $code = $mail->code;

            return true;
        });
        $this->post(route('board.auth.code.store'), ['code' => $code]);
        $this->get(route('board.auth.pin-setup'))->assertOk()->assertSee('class="bd-sign-in__card"', false);
    }

    public function test_a_guest_entering_the_zone_sees_the_landing_with_the_client_area_and_team_sign_in(): void
    {
        config(['board.landing.tagline' => 'Serwis komputerowy i wsparcie IT']);

        $this->get('/board')->assertOk()
            ->assertSee('class="lp-body"', false)
            ->assertSee('<meta name="robots" content="index, follow">', false)
            ->assertSee('Serwis komputerowy i wsparcie IT')
            ->assertSee(route('board_client.home'), false)
            ->assertSee(route('board.auth.login'), false)
            ->assertSee(route('board.landing.match'), false)
            ->assertSeeInOrder(['id="architektura"', 'id="dlug-cyber"', 'id="tokeny-kalkulator"', 'id="partnerzy"', 'id="dopasowanie"'], false);
    }

    public function test_the_landing_calculator_starts_from_the_middle_package(): void
    {
        $this->get('/board')->assertOk()
            ->assertSee('value="10000" aria-describedby="lp-calculator-lead" data-lp-budget', false)
            ->assertSee(text('board::landing.calculator.hours_value', ['hours' => 43]));
    }

    public function test_a_signed_in_member_entering_the_zone_skips_the_landing(): void
    {
        $this->signInCode($this->zoneAccount('anna@example.com', 'Anna Kowalska'));
        $this->post(route($this->zone()->routeName('auth.pin-setup.store')), ['pin' => self::PIN, 'pin_confirmation' => self::PIN]);

        $this->get('/board')->assertRedirect(route('board.dashboard'));
    }

    public function test_the_install_file_creates_the_team_roles(): void
    {
        $this->seed(HeroOrganizationSeeder::class);
        $this->command('polygon:install')->assertSuccessful();

        foreach (['owner', 'manager', 'developer', 'support'] as $role) {
            $this->assertTrue(Role::query()->where('name', $role)->where('guard_name', 'board')->exists(), $role);
        }
    }
}
