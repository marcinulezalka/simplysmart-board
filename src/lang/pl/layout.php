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
    'skip' => 'Przejdź do treści',
    'navigation' => 'Nawigacja',
    'breadcrumb' => 'Ścieżka',
    'sign_out' => 'Wyloguj',
    'groups' => [
        'work' => 'Praca',
        'zones' => 'Strefy',
    ],
    'sections' => [
        'dashboard' => ['label' => 'Pulpit', 'description' => 'Start pracy zespołu.'],
        'projects' => ['label' => 'Projekty', 'description' => 'Projekty klientów, etapy i kamienie milowe.'],
        'tickets' => ['label' => 'Zgłoszenia', 'description' => 'Zgłoszenia klientów z terminami SLA.'],
        'inbox' => ['label' => 'Inbox', 'description' => 'Nowe wątki maili czekające na dopasowanie filtra albo ręczną decyzję.'],
        'time' => ['label' => 'Czas pracy', 'description' => 'Zadania, licznik i zestawienia czasu.'],
        'clients' => ['label' => 'Klienci', 'description' => 'Firmy i osoby kontaktowe.'],
        'vault' => ['label' => 'Menedżer haseł', 'description' => 'Szyfrowany sejf dostępów.'],
        'settings' => ['label' => 'Ustawienia', 'description' => 'Role, zasady sejfu i integracja poczty.'],
    ],
    'units' => [
        'day' => 'd',
        'hour' => 'h',
        'minute' => 'min',
    ],
    'dashboard' => [
        'lead' => 'Terminy SLA, ostatnie zgłoszenia i projekty w toku.',
    ],
];
