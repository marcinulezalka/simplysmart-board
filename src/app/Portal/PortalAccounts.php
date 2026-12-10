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

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Eloquent\Collection;
use Simplysmart\Board\Models\ClientAccount;
use Simplysmart\Board\Models\PortalAccess;
use Simplysmart\Board\Providers\ClientPortalServiceProvider;
use Simplysmart\Polygon\Auth\CreateZoneAccount;
use Simplysmart\Polygon\Contracts\ZoneRegistry;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Organizations\DefaultOrganization;
use Simplysmart\Polygon\Organizations\OrganizationMembership;

/**
 * Konta portalu klienta zakładane i odbierane przez zespół: konto strefy `board_client` (członek organizacji, PIN
 * ustawia przy pierwszym logowaniu kodem z e-maila) z dostępem do jednego kontrahenta; odebranie usuwa konto
 * i dostęp.
 */
final readonly class PortalAccounts
{
    public function __construct(
        private ConnectionInterface $db,
        private ZoneRegistry $zones,
        private CreateZoneAccount $create,
        private OrganizationMembership $membership,
        private DefaultOrganization $defaultOrganization,
    ) {}

    /**
     * @return Collection<int, PortalAccess>
     */
    public function of(Organization $organization): Collection
    {
        $query = PortalAccess::query();
        $query->where(Organization::FOREIGN_KEY, $organization->id)->with(['account', 'client'])->orderByDesc('id');

        return $query->get();
    }

    /**
     * @throws \Simplysmart\Polygon\Auth\AccountAlreadyExists Gdy konto portalu z tym adresem już jest.
     */
    public function grant(Organization $organization, Contractor $client, string $name, string $email): PortalAccess
    {
        return $this->db->transaction(function () use ($organization, $client, $name, $email): PortalAccess {
            $account = $this->create->handle($this->zones->get(ClientPortalServiceProvider::ZONE), $name, $email);
            $this->membership->add($account, $organization);
            $this->defaultOrganization->save($account, $organization);

            $access = new PortalAccess();
            $access->forceFill([
                Organization::FOREIGN_KEY => $organization->id,
                Contractor::FOREIGN_KEY => $client->id,
                PortalAccess::ACCOUNT_ID => $account->getKey(),
            ])->save();

            return $access;
        });
    }

    public function revoke(PortalAccess $access): void
    {
        $this->db->transaction(static function () use ($access): void {
            $account = $access->account;
            $access->delete();

            if ($account instanceof ClientAccount) {
                $account->delete();
            }
        });
    }
}
