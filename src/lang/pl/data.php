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
