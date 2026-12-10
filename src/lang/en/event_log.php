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
    'tables' => [
        'board_projects' => 'project',
        'board_project_stages' => 'project stage',
        'board_project_members' => 'project team',
        'board_milestones' => 'milestone',
        'board_project_notes' => 'project note',
        'board_queues' => 'ticket queue',
        'board_tickets' => 'ticket',
        'board_ticket_messages' => 'ticket message',
        'board_time_tasks' => 'time task',
        'board_time_segments' => 'time entry',
        'board_vault_entries' => 'vault entry',
        'board_vault_grants' => 'vault entry access',
        'board_mailboxes' => 'mailbox',
    ],
];
