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
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Simplysmart\Board\Http\Controllers\LandingController;
use Simplysmart\Board\Providers\BoardServiceProvider;
use Simplysmart\Polygon\Contracts\ZoneRegistry;
use Simplysmart\Polygon\Zones\ZoneMiddlewareRegistrar;
use Simplysmart\Polygon\Zones\ZoneRouteRegistrar;

/**
 * Adres landingu: domyślnie wejście do strefy (`board.home` — `/board` albo `/` przy pustym BOARD_SLUG); przy
 * `board.landing.root` (`BOARD_LANDING_ROOT=true`) i strefie ze slugiem — strona główna domeny (`board.landing`, `GET /`
 * z middleware strefy), a wejście do strefy prowadzi gościa na logowanie zespołu. Formularz dopasowania zostaje w strefie.
 */
final readonly class LandingRoutes
{
    /** Nazwa trasy landingu na stronie głównej domeny (bez prefiksu strefy). */
    public const string ROOT_ROUTE = 'landing';

    public function __construct(
        private Repository $config,
        private Router $router,
        private ZoneRegistry $zones,
    ) {}

    /**
     * Czy landing jest na stronie głównej domeny, osobno od strefy zespołu.
     */
    public function atRoot(): bool
    {
        return $this->config->boolean(BoardServiceProvider::ZONE . '.landing.root', false)
            && $this->config->string(BoardServiceProvider::ZONE . '.zone.slug', '') !== '';
    }

    /**
     * Pełna nazwa trasy, pod którą gość widzi landing.
     */
    public function routeName(): string
    {
        return BoardServiceProvider::ZONE . '.' . ($this->atRoot() ? self::ROOT_ROUTE : ZoneRouteRegistrar::HOME_ROUTE);
    }

    /**
     * Rejestruje `GET /` landingu z middleware strefy `board` (sesja i strażnik strefy, więc zalogowany członek zespołu
     * trafia na swoją stronę startową); trasę do przywrócenia po trasach aplikacji (ZoneRouteRegistrar::claimRoot()).
     */
    public function register(): Route
    {
        $zone = $this->zones->get(BoardServiceProvider::ZONE);

        return $this->router->middleware(ZoneMiddlewareRegistrar::group($zone))
            ->get('/', LandingController::class)
            ->name(BoardServiceProvider::ZONE . '.' . self::ROOT_ROUTE);
    }
}
