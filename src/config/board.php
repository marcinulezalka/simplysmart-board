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

use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\ClientAccount;

/*
 * Strefa zespołu `board` na mechanizmie stref polygon (docs/strefy.md paczki polygon): ekrany logowania i blokady
 * w motywie ModernGrad paczki, strona bezpieczeństwa konta i maile z polygonu. BOARD_SLUG pusty (`BOARD_SLUG=`) — strefa
 * bez segmentu URL, na środowisku, które ma board w katalogu głównym domeny; domyślnie `board`.
 */
$envInt = static fn(string $key, int $default): int => is_numeric($value = env($key)) ? (int) $value : $default;

return [

    'zone' => [
        'name' => 'board',
        'slug' => env('BOARD_SLUG', 'board'),
        'model' => BoardAccount::class,
        'texts' => 'board',
        'views' => [
            'login' => 'board::auth.login',
            'code' => 'board::auth.code',
            'pin_setup' => 'board::auth.pin-setup',
            'pin' => 'board::auth.pin',
            'forgot_pin' => 'board::auth.forgot-pin',
            'unlock' => 'board::account.unlock',
            'security' => 'polygon::account.security',
        ],
        'mail' => [
            'views' => 'polygon::mail',
        ],
    ],

    /*
     * Portal klienta (etap 8, strefa `board_client`): osoby klienta logują się kodem z e-maila i PIN-em na tych samych
     * ekranach co zespół; dostęp nadaje zespół w Ustawienia → Portal klienta.
     */
    'client_zone' => [
        'name' => 'board_client',
        'slug' => env('BOARD_CLIENT_SLUG', 'portal'),
        'model' => ClientAccount::class,
        'texts' => 'board',
        'views' => [
            'login' => 'board::auth.login',
            'code' => 'board::auth.code',
            'pin_setup' => 'board::auth.pin-setup',
            'pin' => 'board::auth.pin',
            'forgot_pin' => 'board::auth.forgot-pin',
            'unlock' => 'board::account.unlock',
            'security' => 'polygon::account.security',
        ],
        'mail' => [
            'views' => 'polygon::mail',
        ],
    ],

    /*
     * Kolorystyka motywu ModernGrad strefy zespołu i portalu klienta (Enums\ThemeAccent): `violet` (domyślny) albo
     * `green` — przełącza tokeny marki (przyciski, linki, pola w fokusie, tła i cienie).
     */
    'theme' => [
        'accent' => env('BOARD_THEME_ACCENT', 'violet'),
    ],

    /*
     * Landing na wejściu do strefy (`/` przy pustym BOARD_SLUG, Http\Controllers\LandingController): opis pod nagłówkiem
     * (pusty — tekst `board::landing.hero.lead`), organizacja, w której formularz dopasowania zakłada zgłoszenia
     * (klucz z pliku instalacji; pusty — jedyna organizacja poza hero, Landing\LandingTickets), i cennik RBH (Landing\RbhPricing): pakiety budżetu startowego w zł netto, stawka za RBH
     * malejąca od `rate_max` (najmniejszy pakiet) do `rate_min` (największy), krok i górna granica suwaka kalkulatora.
     * `root` (`BOARD_LANDING_ROOT=true`, przy niepustym BOARD_SLUG) — landing na stronie głównej domeny (`/`,
     * Landing\LandingRoutes), a strefa zespołu pod swoim slugiem (np. logowanie `/board/signin`).
     */
    'landing' => [
        'root' => (bool) env('BOARD_LANDING_ROOT', false),
        'tagline' => env('BOARD_LANDING_TAGLINE', ''),
        'organization' => env('BOARD_LANDING_ORGANIZATION', ''),
        'rbh' => [
            'packages' => [5000, 10000, 15000],
            'rate_min' => env('BOARD_RBH_RATE_MIN', 200),
            'rate_max' => env('BOARD_RBH_RATE_MAX', 260),
            'step' => 500,
            'calculator_max' => 30000,
        ],
    ],

    /*
     * Godziny pracy zespołu (HH:MM, dni ISO 1 = poniedziałek … 7 = niedziela) — liczenie SLA w trybie godzin pracy
     * (etap 3) i domyślny zegar SLA nowej kolejki: `calendar` (godziny kalendarzowe, 24/7) albo `business`.
     */
    'work_hours' => [
        'start' => env('BOARD_WORK_HOURS_START', '08:00'),
        'end' => env('BOARD_WORK_HOURS_END', '16:00'),
        'days' => env('BOARD_WORK_DAYS', '1,2,3,4,5'),
    ],

    'sla' => [
        'default_clock' => env('BOARD_SLA_DEFAULT_CLOCK', 'business'),
    ],

    /*
     * Sejf haseł (etap 5): klucz szyfrowania sekretów (`base64:` + 32 bajty, `php artisan board:vault:key`), osobny od
     * APP_KEY; klucz poprzedni tylko na czas `board:vault:reencrypt` po zmianie klucza.
     */
    'vault' => [
        'key' => env('BOARD_VAULT_KEY'),
        'previous_key' => env('BOARD_VAULT_PREVIOUS_KEY'),
    ],

    /*
     * Poczta (etap 6): co ile minut cron kolejkuje synchronizację skrzynek IMAP (0 — bez harmonogramu, tylko przycisk
     * „Synchronizuj teraz”), ile dni wstecz sięga pierwsza synchronizacja i ile wiadomości pobiera jedna.
     */
    'mail' => [
        'sync_minutes' => $envInt('BOARD_MAIL_SYNC_MINUTES', 5),
        'initial_days' => $envInt('BOARD_MAIL_INITIAL_DAYS', 7),
        'batch' => $envInt('BOARD_MAIL_BATCH', 100),
    ],

    /*
     * Czas pracy (etap 4): po ilu godzinach działający licznik zatrzymuje się sam (zapomniany licznik); czytany przez
     * `Repository::integer()`.
     */
    'time' => [
        'max_running_hours' => $envInt('BOARD_TIME_MAX_RUNNING_HOURS', 10),
    ],

];
