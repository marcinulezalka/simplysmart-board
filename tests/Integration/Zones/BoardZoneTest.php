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

    public function test_the_sign_in_screens_use_the_fluent_theme_of_the_package_instead_of_polygons_material_design(): void
    {
        $this->get(route('board.auth.login'))
            ->assertOk()
            ->assertSee('/vendor/board/build/', false)
            ->assertDontSee('/vendor/polygon/build/', false)
            ->assertSee('class="bd-sign-in__card"', false)
            ->assertSee(text('board::auth.login_intro.board'));

        $this->get(route('board.auth.forgot-pin'))->assertOk()->assertSee('class="bd-sign-in__card"', false);
    }

    public function test_the_code_and_pin_setup_screens_are_shown_in_the_fluent_theme(): void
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
        config(['board.landing.tagline' => 'Serwis komputerowy i wsparcie IT', 'board.landing.contact_email' => 'sprzedaz@example.com']);

        $this->get('/board')->assertOk()
            ->assertSee('class="bd-landing"', false)
            ->assertSee('<meta name="robots" content="index, follow">', false)
            ->assertSee('Serwis komputerowy i wsparcie IT')
            ->assertSee(route('board_client.home'), false)
            ->assertSee(route('board.auth.login'), false)
            ->assertSee('mailto:sprzedaz@example.com?subject=', false)
            ->assertSeeInOrder(['id="uslugi"', 'id="cennik"', 'Starter', 'Pro', 'Business', 'id="faq"'], false);
    }

    public function test_the_landing_prices_packages_from_the_token_price(): void
    {
        config(['board.landing.token_price' => '3', 'board.landing.plans' => ['starter' => 100]]);

        $this->get('/board')->assertOk()
            ->assertSee(local_money(300))
            ->assertSee(local_money(180))
            ->assertDontSee(text('board::landing.plans.pro.text'));
    }

    public function test_a_signed_in_member_entering_the_zone_skips_the_landing(): void
    {
        $this->signInCode($this->zoneAccount('anna@example.com', 'Anna Kowalska'));
        $this->post(route($this->zone()->routeName('auth.pin-setup.store')), ['pin' => self::PIN, 'pin_confirmation' => self::PIN]);

        $this->get('/board')->assertRedirect(route('board.dashboard'));
    }

    public function test_the_install_file_creates_the_team_roles(): void
    {
        $this->command('polygon:install')->assertSuccessful();

        foreach (['owner', 'manager', 'developer', 'support'] as $role) {
            $this->assertTrue(Role::query()->where('name', $role)->where('guard_name', 'board')->exists(), $role);
        }
    }
}
