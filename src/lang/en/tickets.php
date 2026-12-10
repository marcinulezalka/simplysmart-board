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
    'unresolved' => 'Open',
    'new' => 'New ticket',
    'empty' => 'No tickets in this view.',
    'filters' => 'Status filter',
    'none' => '—',
    'unassigned' => 'Unassigned',
    'no_queue' => 'No queue (no SLA)',
    'requester_hint' => 'Replies go to this address.',
    'project_unknown' => 'Choose a project from the list.',
    'create' => 'Create ticket',
    'created' => 'Ticket :number created.',
    'assign' => 'Assign',
    'assigned' => 'Assignment saved.',
    'resolve' => 'Resolve',
    'resolved' => 'Ticket resolved.',
    'reopen' => 'Reopen',
    'reopened' => 'Ticket reopened.',
    'details' => 'Details',
    'sla' => [
        'title' => 'SLA',
        'left' => ':time left',
        'overdue' => 'overdue by :time',
        'none' => 'no due date',
    ],
    'thread' => [
        'title' => 'Thread',
        'empty' => 'No messages.',
        'reply' => 'Reply',
        'send' => 'Send reply',
        'note' => 'Add internal note',
        'kind' => 'Message kind',
        'sent' => 'Reply sent.',
        'noted' => 'Note added.',
        'saved_no_email' => 'Reply saved in the thread; the ticket has no e-mail address, so no mail was sent.',
        'not_sent' => 'Reply saved in the thread, but the e-mail could not be sent. Try again later.',
        'not_sent_badge' => 'not sent',
        'from' => 'from :sender',
    ],
    'mail' => [
        'footer' => 'To add something to this ticket, reply to this message.',
    ],
    'dashboard' => [
        'sla_queue' => 'SLA queue',
        'sla_empty' => 'No tickets with an SLA due date.',
        'recent' => 'Recent tickets',
        'recent_empty' => 'No tickets.',
        'active_projects' => 'Projects in progress',
        'projects_empty' => 'No projects in progress.',
        'all' => 'All',
    ],
    'project_tickets' => 'Tickets',
    'project_tickets_empty' => 'No tickets for this project.',
];
