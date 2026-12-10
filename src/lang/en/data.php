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
    'project' => [
        'name' => 'Project name',
        'organization_id' => 'Organization',
        'contractor_id' => 'Client',
        'code' => 'Code',
        'stage_id' => 'Stage',
        'queue_id' => 'Ticket queue',
        'manager_id' => 'Manager',
        'starts_on' => 'Start',
        'due_on' => 'Due date',
        'budget' => 'Budget',
        'hourly_rate' => 'Hourly rate',
        'description' => 'Description',
        'status' => 'Status',
    ],
    'project_stage' => [
        'name' => 'Stage',
        'code' => 'Code',
    ],
    'project_member' => [
        'project_id' => 'Project',
        'account_id' => 'Person',
        'role' => 'Project role',
    ],
    'milestone' => [
        'name' => 'Milestone',
        'project_id' => 'Project',
        'due_on' => 'Due date',
        'completed_at' => 'Completed',
    ],
    'project_note' => [
        'name' => 'Note',
        'project_id' => 'Project',
        'author_id' => 'Author',
        'body' => 'Content',
    ],
    'ticket_queue' => [
        'name' => 'Queue name',
        'organization_id' => 'Organization',
        'source' => 'Source',
        'sla_response_minutes' => 'First response SLA',
        'sla_resolve_minutes' => 'Resolution SLA',
        'sla_clock' => 'SLA clock',
    ],
    'ticket' => [
        'name' => 'Subject',
        'organization_id' => 'Organization',
        'number' => 'Number',
        'contractor_id' => 'Client',
        'project_id' => 'Project',
        'queue_id' => 'Queue',
        'priority' => 'Priority',
        'assignee_id' => 'Assignee',
        'requester_email' => 'Requester e-mail',
        'sla_due_at' => 'SLA due',
        'first_response_at' => 'First response',
        'resolved_at' => 'Resolved',
        'status' => 'Status',
    ],
    'ticket_message' => [
        'name' => 'Message',
        'ticket_id' => 'Ticket',
        'direction' => 'Kind',
        'author_id' => 'Author',
        'sender_email' => 'Sender',
        'body' => 'Message',
        'message_id' => 'Message ID',
        'sent_at' => 'Sent',
    ],
    'time_task' => [
        'name' => 'Task',
        'organization_id' => 'Organization',
        'account_id' => 'Person',
        'project_id' => 'Project',
        'work_date' => 'Work day',
        'title_key' => 'Normalized title',
    ],
    'time_segment' => [
        'name' => 'Task',
        'task_id' => 'Task',
        'started_at' => 'Start',
        'ended_at' => 'End',
    ],
    'vault_entry' => [
        'name' => 'Entry name',
        'organization_id' => 'Organization',
        'project_id' => 'Project',
        'kind' => 'Kind',
        'login' => 'Login',
        'secret' => 'Password',
        'url' => 'Address',
        'notes' => 'Notes',
    ],
    'vault_grant' => [
        'entry_id' => 'Vault entry',
        'account_id' => 'Person',
        'level' => 'Access level',
    ],
    'vault_access' => [
        'entry_id' => 'Vault entry',
        'account_id' => 'Person',
        'action' => 'Event',
        'ip' => 'IP address',
        'user_agent' => 'Browser',
    ],
    'vault_link' => [
        'entry_id' => 'Vault entry',
        'account_id' => 'Author',
        'token_hash' => 'Token hash',
        'expires_at' => 'Valid until',
        'used_at' => 'Opened',
    ],
    'id' => 'Identifier',
    'token' => 'Token',
    'parent_id' => 'Parent',
    'name' => 'Name',
    'status' => 'Status',
    'is_active' => 'Active',
    'is_default' => 'Default',
    'sort_order' => 'Order',
    'json_attributes' => 'Attributes',
    'json_default_settings' => 'Default settings',
    'json_tags' => 'Tags',
    'json_i18n' => 'Translations',
    'json_migrations' => 'Migrations',
    'checksum' => 'Checksum',
    'json_archive' => 'Archive',
    'created_at' => 'Created',
    'updated_at' => 'Updated',
    'deleted_at' => 'Deleted',
];
