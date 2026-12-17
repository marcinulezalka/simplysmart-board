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

return [
    'skip' => 'Skip to content',
    'navigation' => 'Navigation',
    'breadcrumb' => 'Breadcrumb',
    'sign_out' => 'Sign out',
    'groups' => [
        'work' => 'Work',
        'zones' => 'Zones',
    ],
    'sections' => [
        'dashboard' => ['label' => 'Dashboard', 'description' => 'Team start page.'],
        'projects' => ['label' => 'Projects', 'description' => 'Client projects, stages and milestones.'],
        'tickets' => ['label' => 'Tickets', 'description' => 'Client tickets with SLA deadlines.'],
        'inbox' => ['label' => 'Inbox', 'description' => 'New mail threads awaiting a filter match or manual review.'],
        'time' => ['label' => 'Time tracking', 'description' => 'Tasks, timer and time reports.'],
        'clients' => ['label' => 'Clients', 'description' => 'Companies and contact people.'],
        'vault' => ['label' => 'Password manager', 'description' => 'Encrypted credentials vault.'],
        'settings' => ['label' => 'Settings', 'description' => 'Roles, vault rules and mail integration.'],
    ],
    'units' => [
        'day' => 'd',
        'hour' => 'h',
        'minute' => 'min',
    ],
    'dashboard' => [
        'lead' => 'SLA due dates, recent tickets and projects in progress.',
    ],
];
