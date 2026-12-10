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

namespace Simplysmart\Board\Models;

use Simplysmart\Board\Providers\ClientPortalServiceProvider;
use Simplysmart\Polygon\Models\ZoneAccount;

/**
 * Konto osoby klienta w portalu (`board_client_accounts`, strefa `board_client`); dostęp do kontrahenta daje
 * Models\PortalAccess.
 */
final class ClientAccount extends ZoneAccount
{
    public const string TABLE = ClientPortalServiceProvider::ZONE . '_accounts';

    protected $table = self::TABLE;

    protected string $guard_name = ClientPortalServiceProvider::ZONE;
}
