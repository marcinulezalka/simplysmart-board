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
];
