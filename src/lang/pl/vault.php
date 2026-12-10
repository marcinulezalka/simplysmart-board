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
    'title' => 'Sejf haseł',
    'lead' => 'Wpisy projektów, do których masz dostęp. Podgląd wymaga PIN-u i trafia do dziennika.',
    'new' => 'Nowy wpis',
    'edit' => 'Edytuj wpis',
    'save' => 'Zapisz wpis',
    'saved' => 'Wpis sejfu zapisany.',
    'empty' => 'Brak wpisów, do których masz dostęp.',
    'count' => 'wpisy: :count',
    'fields' => 'Wpis',
    'show_secret' => 'Pokaż hasło',
    'copy' => 'Kopiuj',
    'copied' => 'Skopiowano; wpis w dzienniku dostępu.',
    'revealed' => 'Hasło odsłonięte: :name · wpis w dzienniku dostępu.',
    'secret_keep' => 'Puste pole zostawia zapisane hasło.',
    'no_key' => 'Sejf nie ma klucza szyfrowania (BOARD_VAULT_KEY) — wpisów nie da się zapisać ani odsłonić.',
    'grants' => 'Dostęp osób',
    'grants_hint' => 'Bez wpisu wpis widzi zespół projektu z uprawnieniem do sejfu i osoby zarządzające sejfem.',
    'grants_team' => 'Zespół projektu i osoby zarządzające sejfem.',
    'no_grant' => 'Bez osobnego dostępu',
    'log' => 'Dziennik dostępu',
    'log_empty' => 'Brak zdarzeń.',
    'log_when' => 'Kiedy',
    'log_who' => 'Kto',
    'log_what' => 'Zdarzenie',
    'log_ip' => 'Adres',
    'log_link' => 'link czasowy',
    'pin' => [
        'title' => 'Podaj PIN do sejfu',
        'label' => 'PIN',
        'note' => 'Podgląd zostanie zapisany w dzienniku dostępu i wygaśnie po :seconds sekundach.',
        'invalid' => 'Nieprawidłowy PIN. Po kilku błędnych próbach konto zostanie zablokowane.',
        'locked' => 'Konto jest zablokowane po błędnych próbach PIN-u.',
    ],
    'link' => [
        'title' => 'Link czasowy',
        'validity' => 'Ważność',
        'create' => 'Utwórz link',
        'created' => 'Link utworzony. Skopiuj go teraz — nie będzie pokazany ponownie.',
        'hint' => 'Link działa raz i wygasa po terminie; każde otwarcie trafia do dziennika.',
        'expired_title' => 'Link wygasł',
        'expired' => 'Ten link był już otwarty albo minął jego termin.',
        'once' => 'Link wygasł po tym otwarciu. Zapisz dane w bezpiecznym miejscu.',
    ],
    'rules' => [
        'title' => 'Zasady sejfu',
        'pin' => 'PIN przed podglądem',
        'hide' => 'Automatyczne ukrycie po :seconds s',
        'links' => 'Linki czasowe (do 24 h, jednorazowe)',
        'log' => 'Dziennik dostępu',
        'on' => 'Włączone',
        'off' => 'Wyłączone',
    ],
];
