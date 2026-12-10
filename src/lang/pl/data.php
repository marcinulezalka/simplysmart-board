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
        'name' => 'Nazwa projektu',
        'organization_id' => 'Organizacja',
        'contractor_id' => 'Klient',
        'code' => 'Kod',
        'stage_id' => 'Etap',
        'queue_id' => 'Kolejka zgłoszeń',
        'manager_id' => 'Opiekun',
        'starts_on' => 'Początek',
        'due_on' => 'Termin',
        'budget' => 'Budżet',
        'hourly_rate' => 'Stawka godzinowa',
        'description' => 'Opis',
        'status' => 'Stan',
    ],
    'project_stage' => [
        'name' => 'Etap',
        'code' => 'Kod',
    ],
    'project_member' => [
        'project_id' => 'Projekt',
        'account_id' => 'Osoba',
        'role' => 'Rola w projekcie',
    ],
    'milestone' => [
        'name' => 'Kamień milowy',
        'project_id' => 'Projekt',
        'due_on' => 'Termin',
        'completed_at' => 'Ukończono',
    ],
    'project_note' => [
        'name' => 'Notatka',
        'project_id' => 'Projekt',
        'author_id' => 'Autor',
        'body' => 'Treść',
    ],
    'ticket_queue' => [
        'name' => 'Nazwa kolejki',
        'organization_id' => 'Organizacja',
        'source' => 'Źródło',
        'sla_response_minutes' => 'SLA pierwszej odpowiedzi',
        'sla_resolve_minutes' => 'SLA rozwiązania',
        'sla_clock' => 'Zegar SLA',
    ],
    'ticket' => [
        'name' => 'Temat',
        'organization_id' => 'Organizacja',
        'number' => 'Numer',
        'contractor_id' => 'Klient',
        'project_id' => 'Projekt',
        'queue_id' => 'Kolejka',
        'priority' => 'Priorytet',
        'assignee_id' => 'Przypisany',
        'requester_email' => 'E-mail zgłaszającego',
        'sla_due_at' => 'Termin SLA',
        'first_response_at' => 'Pierwsza odpowiedź',
        'resolved_at' => 'Rozwiązano',
        'status' => 'Stan',
    ],
    'ticket_message' => [
        'name' => 'Wiadomość',
        'ticket_id' => 'Zgłoszenie',
        'direction' => 'Rodzaj',
        'author_id' => 'Autor',
        'sender_email' => 'Nadawca',
        'body' => 'Treść',
        'message_id' => 'Identyfikator wiadomości',
        'sent_at' => 'Wysłano',
    ],
    'time_task' => [
        'name' => 'Zadanie',
        'organization_id' => 'Organizacja',
        'account_id' => 'Osoba',
        'project_id' => 'Projekt',
        'work_date' => 'Dzień pracy',
        'title_key' => 'Tytuł znormalizowany',
    ],
    'time_segment' => [
        'name' => 'Zadanie',
        'task_id' => 'Zadanie',
        'started_at' => 'Początek',
        'ended_at' => 'Koniec',
    ],
    'vault_entry' => [
        'name' => 'Nazwa wpisu',
        'organization_id' => 'Organizacja',
        'project_id' => 'Projekt',
        'kind' => 'Rodzaj',
        'login' => 'Login',
        'secret' => 'Hasło',
        'url' => 'Adres',
        'notes' => 'Notatki',
    ],
    'vault_grant' => [
        'entry_id' => 'Wpis sejfu',
        'account_id' => 'Osoba',
        'level' => 'Poziom dostępu',
    ],
    'vault_access' => [
        'entry_id' => 'Wpis sejfu',
        'account_id' => 'Osoba',
        'action' => 'Zdarzenie',
        'ip' => 'Adres IP',
        'user_agent' => 'Przeglądarka',
    ],
    'vault_link' => [
        'entry_id' => 'Wpis sejfu',
        'account_id' => 'Autor',
        'token_hash' => 'Skrót tokenu',
        'expires_at' => 'Ważny do',
        'used_at' => 'Otwarto',
    ],
    'id' => 'Identyfikator',
    'token' => 'Token',
    'parent_id' => 'Element nadrzędny',
    'name' => 'Nazwa',
    'status' => 'Stan',
    'is_active' => 'Aktywny',
    'is_default' => 'Domyślny',
    'sort_order' => 'Kolejność',
    'json_attributes' => 'Atrybuty',
    'json_default_settings' => 'Ustawienia domyślne',
    'json_tags' => 'Tagi',
    'json_i18n' => 'Tłumaczenia',
    'json_migrations' => 'Migracje',
    'checksum' => 'Suma kontrolna',
    'json_archive' => 'Archiwum',
    'created_at' => 'Utworzono',
    'updated_at' => 'Zmieniono',
    'deleted_at' => 'Usunięto',
];
