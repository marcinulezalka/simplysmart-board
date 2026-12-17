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
        'draft' => 'Szkic',
        'active' => 'W toku',
        'on_hold' => 'Wstrzymany',
        'completed' => 'Zakończony',
    ],
    'sla_clock' => [
        'calendar' => 'Godziny kalendarzowe',
        'business' => 'Godziny pracy',
    ],
    'queue_source' => [
        'manual' => 'Ręcznie',
        'email' => 'E-mail',
        'landing' => 'Formularz na stronie',
    ],
    'mailbox_filter_field' => [
        'sender' => 'Nadawca',
        'subject' => 'Temat',
        'recipient' => 'Odbiorca',
    ],
    'mailbox_filter_mode' => [
        'include' => 'Dołącz',
        'exclude' => 'Wyklucz',
    ],
    'ticket_priority' => [
        'low' => 'Niski',
        'normal' => 'Normalny',
        'high' => 'Wysoki',
        'urgent' => 'Pilny',
    ],
    'ticket_status' => [
        'new' => 'Nowe',
        'open' => 'W toku',
        'waiting' => 'Czeka na klienta',
        'resolved' => 'Rozwiązane',
    ],
    'message_direction' => [
        'incoming' => 'Zgłaszający',
        'outgoing' => 'Odpowiedź',
        'note' => 'Notatka wewnętrzna',
    ],
    'vault_entry_kind' => [
        'ftp' => 'FTP',
        'ssh' => 'SSH',
        'panel' => 'Panel',
        'database' => 'Baza danych',
        'other' => 'Inne',
    ],
    'vault_access_level' => [
        'view' => 'Podgląd',
        'edit' => 'Edycja',
    ],
    'vault_action' => [
        'reveal' => 'Odsłonięcie',
        'copy' => 'Kopia',
        'pin_failed' => 'Błędny PIN',
        'link_created' => 'Link utworzony',
        'link_opened' => 'Link otwarty',
        'link_expired' => 'Link wygasły',
        'updated' => 'Zmiana wpisu',
    ],
];
