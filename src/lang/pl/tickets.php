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
    'unresolved' => 'Otwarte',
    'new' => 'Nowe zgłoszenie',
    'empty' => 'Brak zgłoszeń w tym widoku.',
    'filters' => 'Filtr stanu',
    'none' => '—',
    'unassigned' => 'Nieprzypisane',
    'no_queue' => 'Bez kolejki (bez SLA)',
    'requester_hint' => 'Na ten adres pójdzie odpowiedź.',
    'project_unknown' => 'Wybierz projekt z listy.',
    'create' => 'Utwórz zgłoszenie',
    'created' => 'Zgłoszenie :number utworzone.',
    'assign' => 'Przypisz',
    'assigned' => 'Przypisanie zapisane.',
    'resolve' => 'Rozwiąż',
    'resolved' => 'Zgłoszenie rozwiązane.',
    'reopen' => 'Otwórz ponownie',
    'reopened' => 'Zgłoszenie otwarte ponownie.',
    'details' => 'Szczegóły',
    'sla' => [
        'title' => 'SLA',
        'left' => 'zostało :time',
        'overdue' => 'po terminie :time',
        'none' => 'bez terminu',
    ],
    'thread' => [
        'title' => 'Wątek',
        'empty' => 'Brak wiadomości.',
        'reply' => 'Odpowiedź',
        'send' => 'Wyślij odpowiedź',
        'note' => 'Dodaj notatkę wewnętrzną',
        'kind' => 'Rodzaj wiadomości',
        'sent' => 'Odpowiedź wysłana.',
        'noted' => 'Notatka dodana.',
        'saved_no_email' => 'Odpowiedź zapisana w wątku; zgłoszenie nie ma adresu e-mail, więc mail nie wyszedł.',
        'not_sent' => 'Odpowiedź zapisana w wątku, ale wysyłka maila się nie udała. Spróbuj ponownie później.',
        'not_sent_badge' => 'niewysłana',
        'from' => 'od :sender',
    ],
    'mail' => [
        'footer' => 'Aby dopisać coś do zgłoszenia, odpowiedz na tę wiadomość.',
    ],
    'dashboard' => [
        'sla_queue' => 'Kolejka SLA',
        'sla_empty' => 'Brak zgłoszeń z terminem SLA.',
        'recent' => 'Ostatnie zgłoszenia',
        'recent_empty' => 'Brak zgłoszeń.',
        'active_projects' => 'Projekty w toku',
        'projects_empty' => 'Brak projektów w toku.',
        'all' => 'Wszystkie',
    ],
    'project_tickets' => 'Zgłoszenia',
    'project_tickets_empty' => 'Brak zgłoszeń projektu.',
];
