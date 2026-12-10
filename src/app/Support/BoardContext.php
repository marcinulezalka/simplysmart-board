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

namespace Simplysmart\Board\Support;

use Simplysmart\Board\Enums\BoardPermission;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Polygon\Contracts\CurrentAccount;
use Simplysmart\Polygon\Contracts\CurrentOrganization;
use Simplysmart\Polygon\Contracts\CurrentZone;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Zones\ZoneDefinition;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * Kontekst żądania strefy `board`: strefa, zalogowane konto i organizacja, w której pracuje (Contracts\CurrentOrganization
 * polygonu). Konto bez organizacji nie ma danych zespołu — ekrany danych odpowiadają 403.
 */
final readonly class BoardContext
{
    public function __construct(
        private CurrentZone $zone,
        private CurrentAccount $account,
        private CurrentOrganization $organization,
    ) {}

    public function zone(): ZoneDefinition
    {
        return $this->zone->get();
    }

    public function account(): BoardAccount
    {
        $account = $this->account->require();

        return $account instanceof BoardAccount ? $account : throw new AccessDeniedHttpException();
    }

    public function organization(): Organization
    {
        return $this->organizationOrNull() ?? throw new AccessDeniedHttpException();
    }

    /**
     * Organizacja konta albo null (konto bez organizacji — np. pulpit pokazuje wtedy same kafelki).
     */
    public function organizationOrNull(): ?Organization
    {
        return $this->organization->get();
    }

    /**
     * Konto ma uprawnienie strefy w bieżącej organizacji (role liczone przez polygon w kontekście organizacji).
     */
    public function can(BoardPermission $permission): bool
    {
        return $this->account()->can($permission->value);
    }

    /**
     * Pełna nazwa trasy strefy z krótkiej (`projects.show` → `board.projects.show`).
     */
    public function route(string $name): string
    {
        return $this->zone()->routeName($name);
    }
}
