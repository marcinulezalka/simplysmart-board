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

use Simplysmart\Board\Landing\LandingRoutes;
use Simplysmart\Board\Tests\Integration\BoardTestCase;

/**
 * Adres landingu: domyślnie wejście do strefy, przy `board.landing.root` strona główna domeny, a wejście do strefy
 * prowadzi gościa na logowanie zespołu.
 */
class LandingRoutesTest extends BoardTestCase
{
    public function test_by_default_the_guest_sees_the_landing_on_the_zone_entry(): void
    {
        $this->assertFalse($this->app->make(LandingRoutes::class)->atRoot());

        $this->get(route('board.home'))->assertOk()->assertSee('data-lp-match', false);
    }

    public function test_with_the_landing_on_the_domain_root_the_zone_entry_leads_the_guest_to_the_sign_in(): void
    {
        $this->landingAtRoot();

        $this->get('/')->assertOk()->assertSee('data-lp-match', false)->assertSee(route('board.auth.login'), false);
        $this->get(route('board.home'))->assertRedirect(route('board.auth.login'));
        $this->assertStringEndsWith('/board/signin', route('board.auth.login'));
    }

    public function test_with_the_landing_on_the_domain_root_a_signed_in_member_goes_from_the_root_to_the_dashboard(): void
    {
        $this->landingAtRoot();
        $this->signInWithRole('owner');

        $this->get('/')->assertRedirect(route('board.dashboard'));
    }

    public function test_the_landing_stays_on_the_zone_entry_when_the_zone_itself_is_on_the_domain_root(): void
    {
        config(['board.landing.root' => true, 'board.zone.slug' => '']);

        $this->assertFalse($this->app->make(LandingRoutes::class)->atRoot());
        $this->assertSame('board.home', $this->app->make(LandingRoutes::class)->routeName());
    }

    /**
     * Landing na stronie głównej domeny po uruchomieniu aplikacji (trasy strefy zarejestrowane z domyślnym configiem).
     */
    private function landingAtRoot(): void
    {
        config(['board.landing.root' => true]);
        $this->app->make(LandingRoutes::class)->register();
        $this->app->make('router')->getRoutes()->refreshNameLookups();
    }
}
