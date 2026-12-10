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

namespace Simplysmart\Board\Enums;

/**
 * Uprawnienia strefy `board` używane w trasach (pełna lista i przypisania do ról: database/install/board.json).
 */
enum BoardPermission: string
{
    case ClientsView = 'clients.view';
    case ClientsManage = 'clients.manage';
    case ProjectsView = 'projects.view';
    case ProjectsManage = 'projects.manage';
    case TicketsView = 'tickets.view';
    case TicketsManage = 'tickets.manage';
    case TimeTrack = 'time.track';
    case TimeTeam = 'time.team';
    case VaultView = 'vault.view';
    case VaultManage = 'vault.manage';
    case SettingsManage = 'settings.manage';
}
