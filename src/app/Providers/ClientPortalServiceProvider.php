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

namespace Simplysmart\Board\Providers;

use Illuminate\Config\Repository;
use Simplysmart\Polygon\Zones\ZoneServiceProvider;

/**
 * Strefa portalu klienta `board_client` (etap 8, `BOARD_CLIENT_SLUG`, domyślnie `/portal`): konta osób klienta
 * (`board_client_accounts`) z dostępem do zgłoszeń i projektów jednego kontrahenta organizacji
 * (`Models\PortalAccess`), bez sejfu i bez danych wewnętrznych zespołu. Konfiguracja: `board.client_zone`.
 */
final class ClientPortalServiceProvider extends ZoneServiceProvider
{
    public const string ZONE = 'board_client';

    protected function routeNamePrefix(): string
    {
        return self::ZONE;
    }

    protected function zoneConfig(): array
    {
        return $this->app->make(Repository::class)->array(BoardServiceProvider::ZONE . '.client_zone', []);
    }

    protected function routesPath(): string
    {
        return BoardServiceProvider::ROOT . '/routes/portal';
    }
}
