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

namespace Simplysmart\Board\Navigation;

use Illuminate\Http\Request;
use Simplysmart\Board\Enums\Icon;
use Simplysmart\Polygon\Contracts\CurrentAccount;
use Simplysmart\Polygon\Contracts\CurrentZone;
use Simplysmart\Polygon\Navigation\NavigationItem;
use Simplysmart\Polygon\Navigation\VisibleNavigationItem;
use Simplysmart\Polygon\Navigation\ZoneNavigation;

/**
 * Pasek boczny strefy `board` (layout `board::layouts.app`): sekcje przefiltrowane przez Navigation\ZoneNavigation
 * polygonu (trasa istnieje i konto może ją otworzyć według uprawnień z middleware trasy), pogrupowane w kolejności
 * listy — grupa „Praca” (pulpit, projekty, zgłoszenia, czas pracy, klienci) i „Strefy” (sejf, ustawienia). Pozycja
 * bez trasy nie pokazuje się, więc kolejne etapy dopisują tylko trasy. Ikona to wartość Enums\Icon.
 */
final readonly class BoardNavigation
{
    /** Trasa pulpitu (cel po zalogowaniu). */
    public const string DASHBOARD = 'dashboard';

    public function __construct(
        private CurrentZone $zone,
        private CurrentAccount $account,
        private ZoneNavigation $navigation,
    ) {}

    /**
     * Wszystkie sekcje w kolejności paska bocznego.
     *
     * @return list<NavigationItem>
     */
    public function items(): array
    {
        $work = text('board::layout.groups.work');
        $zones = text('board::layout.groups.zones');

        return [
            $this->item(self::DASHBOARD, 'dashboard', Icon::Home, $work),
            $this->item('projects.index', 'projects', Icon::Projects, $work),
            $this->item('tickets.index', 'tickets', Icon::Tickets, $work),
            $this->item('time.index', 'time', Icon::Time, $work),
            $this->item('clients.index', 'clients', Icon::Clients, $work),
            $this->item('vault.index', 'vault', Icon::Vault, $zones),
            $this->item('settings.index', 'settings', Icon::Settings, $zones),
        ];
    }

    /**
     * Sekcje, które bieżące konto może otworzyć, pogrupowane etykietą grupy.
     *
     * @return array<string, list<VisibleNavigationItem>>
     */
    public function groups(Request $request): array
    {
        $groups = [];

        foreach ($this->navigation->visible($this->zone->get(), $this->account->require(), $this->items(), $request) as $section) {
            $groups[$section->item->group][] = $section;
        }

        return $groups;
    }

    private function item(string $route, string $key, Icon $icon, string $group): NavigationItem
    {
        return new NavigationItem($route, text("board::layout.sections.{$key}.label"), $icon->value, $group, text("board::layout.sections.{$key}.description"));
    }
}
