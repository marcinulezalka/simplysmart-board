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
    'project_status' => [
        'draft' => 'Draft',
        'active' => 'In progress',
        'on_hold' => 'On hold',
        'completed' => 'Completed',
    ],
    'sla_clock' => [
        'calendar' => 'Calendar hours',
        'business' => 'Business hours',
    ],
    'queue_source' => [
        'manual' => 'Manual',
        'email' => 'E-mail',
    ],
    'ticket_priority' => [
        'low' => 'Low',
        'normal' => 'Normal',
        'high' => 'High',
        'urgent' => 'Urgent',
    ],
    'ticket_status' => [
        'new' => 'New',
        'open' => 'In progress',
        'waiting' => 'Waiting for client',
        'resolved' => 'Resolved',
    ],
    'message_direction' => [
        'incoming' => 'Requester',
        'outgoing' => 'Reply',
        'note' => 'Internal note',
    ],
];
