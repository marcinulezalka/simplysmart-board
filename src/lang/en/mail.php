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
    'title' => 'Mail integration',
    'lead' => 'The IMAP mailbox whose e-mails become tickets: new threads as tickets, replies in their threads.',
    'mailbox' => 'IMAP mailbox',
    'save' => 'Save mailbox',
    'saved' => 'Mailbox saved.',
    'active' => 'Sync the mailbox automatically',
    'password_keep' => 'Leave the password empty to keep the saved one.',
    'no_queues' => 'Add a ticket queue first — new e-mails go to the chosen queue.',
    'queue_unknown' => 'Choose a queue of this organization.',
    'test' => 'Test connection',
    'test_ok' => 'The connection works.',
    'test_failed' => 'No connection: :error',
    'sync' => 'Sync now',
    'sync_queued' => 'Sync queued.',
    'never' => 'not yet',
    'from_mail' => 'From mail (:count)',
    'archive_hint' => 'Archive folder: imported messages are always moved out of the mailbox into this folder so no second copy stays there. Empty — the “:folder” folder. The folder is created if missing.',
    'no_subject' => '(no subject)',
    'empty_body' => '(empty message)',
    'state' => [
        'connected' => 'Connected',
        'error' => 'Error',
        'new' => 'Not synced',
    ],
    'settings_card' => 'Mailbox :mailbox · last sync: :at',
    'settings_none' => 'No mailbox — tickets are manual only.',
    'configure' => 'Configure',
    'filters' => 'Mailbox filters',
    'filters_lead' => 'Without any “Include” rule every new mail thread opens a ticket — same as before. An “Exclude” rule always wins, even when another rule also matches; with “Include” rules one match is enough. Unmatched threads only go to the Inbox, for a manual decision.',
    'filter_value_hint' => 'The match is a text fragment, case-insensitive — e.g. “spam.com” also matches “nospam.com”. To match only the domain, enter “@domain.com”.',
    'filters_empty' => 'No rules yet — every new thread opens a ticket.',
    'filter_add' => 'Add rule',
    'filter_remove' => 'Remove',
    'filter_added' => 'Rule added.',
    'filter_removed' => 'Rule removed.',
];
