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
];
