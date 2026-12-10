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

namespace Simplysmart\Board\Portal;

use Simplysmart\Board\Models\ClientAccount;
use Simplysmart\Board\Models\PortalAccess;
use Simplysmart\Polygon\Contracts\CurrentAccount;
use Simplysmart\Polygon\Contracts\CurrentZone;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * Kontekst żądania portalu klienta: zalogowane konto strefy `board_client` i jego dostęp do kontrahenta; konto bez
 * dostępu (odebranego przez zespół) dostaje 403.
 */
final readonly class PortalContext
{
    public function __construct(
        private CurrentZone $zone,
        private CurrentAccount $account,
    ) {}

    public function account(): ClientAccount
    {
        $account = $this->account->require();

        return $account instanceof ClientAccount ? $account : throw new AccessDeniedHttpException();
    }

    public function access(): PortalAccess
    {
        $query = PortalAccess::query();
        $query->where(PortalAccess::ACCOUNT_ID, $this->account()->getKey())->with(['client', 'organization']);

        return $query->first() ?? throw new AccessDeniedHttpException();
    }

    /**
     * Pełna nazwa trasy portalu z krótkiej (`tickets.show` → `board_client.tickets.show`).
     */
    public function route(string $name): string
    {
        return $this->zone->get()->routeName($name);
    }
}
