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
        'landing' => 'Website form',
    ],
    'mailbox_filter_field' => [
        'sender' => 'Sender',
        'subject' => 'Subject',
        'recipient' => 'Recipient',
    ],
    'mailbox_filter_mode' => [
        'include' => 'Include',
        'exclude' => 'Exclude',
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
    'vault_entry_kind' => [
        'ftp' => 'FTP',
        'ssh' => 'SSH',
        'panel' => 'Panel',
        'database' => 'Database',
        'other' => 'Other',
    ],
    'vault_access_level' => [
        'view' => 'View',
        'edit' => 'Edit',
    ],
    'vault_action' => [
        'reveal' => 'Reveal',
        'copy' => 'Copy',
        'pin_failed' => 'Wrong PIN',
        'link_created' => 'Link created',
        'link_opened' => 'Link opened',
        'link_expired' => 'Expired link',
        'updated' => 'Entry changed',
    ],
];
