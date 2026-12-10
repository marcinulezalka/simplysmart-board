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
    'queues' => [
        'title' => 'Ticket queues',
        'empty' => 'No queues. Tickets without a queue have no SLA due date.',
        'new' => 'New queue',
        'edit' => 'Edit queue',
        'save' => 'Save queue',
        'created' => 'Queue added.',
        'updated' => 'Queue saved.',
        'hours' => 'Time in hours; leave empty for no due date.',
        'active' => 'Queue active (available in forms)',
        'inactive' => 'Inactive',
        'sla_value' => ':response / :resolve',
    ],
];
