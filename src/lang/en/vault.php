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
    'title' => 'Password vault',
    'lead' => 'Entries of projects you can access. Revealing needs your PIN and is logged.',
    'new' => 'New entry',
    'edit' => 'Edit entry',
    'save' => 'Save entry',
    'saved' => 'Vault entry saved.',
    'empty' => 'No entries you can access.',
    'count' => 'entries: :count',
    'fields' => 'Entry',
    'show_secret' => 'Show password',
    'copy' => 'Copy',
    'copied' => 'Copied; logged in the access log.',
    'revealed' => 'Password revealed: :name · logged in the access log.',
    'secret_keep' => 'Leave empty to keep the saved password.',
    'no_key' => 'The vault has no encryption key (BOARD_VAULT_KEY) — entries cannot be saved or revealed.',
    'grants' => 'Personal access',
    'grants_hint' => 'Without an entry, the project team with vault access and vault managers see it.',
    'grants_team' => 'Project team and vault managers.',
    'no_grant' => 'No separate access',
    'log' => 'Access log',
    'log_empty' => 'No events.',
    'log_when' => 'When',
    'log_who' => 'Who',
    'log_what' => 'Event',
    'log_ip' => 'Address',
    'log_link' => 'time-limited link',
    'pin' => [
        'title' => 'Enter your vault PIN',
        'label' => 'PIN',
        'note' => 'The preview is logged in the access log and hides after :seconds seconds.',
        'invalid' => 'Wrong PIN. After several wrong attempts the account is locked.',
        'locked' => 'The account is locked after wrong PIN attempts.',
    ],
    'link' => [
        'title' => 'Time-limited link',
        'validity' => 'Valid for',
        'create' => 'Create link',
        'created' => 'Link created. Copy it now — it will not be shown again.',
        'hint' => 'The link works once and expires after its time; every opening is logged.',
        'expired_title' => 'Link expired',
        'expired' => 'This link was already opened or has expired.',
        'once' => 'The link expired with this opening. Store the data somewhere safe.',
    ],
    'rules' => [
        'title' => 'Vault rules',
        'pin' => 'PIN before preview',
        'hide' => 'Auto-hide after :seconds s',
        'links' => 'Time-limited links (up to 24 h, single use)',
        'log' => 'Access log',
        'on' => 'On',
        'off' => 'Off',
    ],
];
