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
    'title' => 'Integracja poczty',
    'lead' => 'Skrzynka IMAP, z której maile trafiają do zgłoszeń: nowe wątki jako zgłoszenia, odpowiedzi do ich wątków.',
    'mailbox' => 'Skrzynka IMAP',
    'save' => 'Zapisz skrzynkę',
    'saved' => 'Skrzynka zapisana.',
    'active' => 'Synchronizuj skrzynkę automatycznie',
    'password_keep' => 'Puste hasło zostawia zapisane.',
    'no_queues' => 'Najpierw dodaj kolejkę zgłoszeń — nowe maile trafiają do wybranej kolejki.',
    'queue_unknown' => 'Wybierz kolejkę tej organizacji.',
    'test' => 'Testuj połączenie',
    'test_ok' => 'Połączenie działa.',
    'test_failed' => 'Brak połączenia: :error',
    'sync' => 'Synchronizuj teraz',
    'sync_queued' => 'Synchronizacja dodana do kolejki.',
    'never' => 'jeszcze nie',
    'from_mail' => 'Z poczty (:count)',
    'archive_hint' => 'Folder archiwum: po imporcie wiadomości są zawsze przenoszone ze skrzynki do tego folderu, żeby nie zostawała druga kopia. Puste pole — folder „:folder”. Folder powstanie sam, jeśli go nie ma.',
    'no_subject' => '(bez tematu)',
    'empty_body' => '(pusta wiadomość)',
    'state' => [
        'connected' => 'Połączone',
        'error' => 'Błąd',
        'new' => 'Bez synchronizacji',
    ],
    'settings_card' => 'Skrzynka :mailbox · ostatnia synchronizacja: :at',
    'settings_none' => 'Brak skrzynki — zgłoszenia tylko ręczne.',
    'configure' => 'Skonfiguruj',
    'filters' => 'Filtry skrzynki',
    'filters_lead' => 'Bez żadnej reguły „Dołącz” każdy nowy wątek maila zakłada zgłoszenie — tak jak dotąd. Reguła „Wyklucz” zawsze wygrywa, nawet gdy inna reguła też pasuje; z regułami „Dołącz” wystarczy dopasowanie jednej. Niedopasowane wątki trafiają tylko do Inbox, do ręcznej decyzji.',
    'filter_value_hint' => 'Dopasowanie to fragment tekstu, bez rozróżniania wielkości liter — np. „spam.pl” dopasuje też „nospam.pl”. Żeby dopasować tylko domenę, wpisz „@domena.pl”.',
    'filters_empty' => 'Brak reguł — każdy nowy wątek zakłada zgłoszenie.',
    'filter_add' => 'Dodaj regułę',
    'filter_remove' => 'Usuń',
    'filter_added' => 'Reguła dodana.',
    'filter_removed' => 'Reguła usunięta.',
];
