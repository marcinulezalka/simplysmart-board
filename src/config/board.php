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

/*
 * Strefa zespołu `board` na mechanizmie stref polygon (docs/strefy.md paczki polygon). Etap 0: ekrany logowania, konta
 * i maile z widoków polygonu; w etapie 1 zastąpią je widoki w motywie Fluent 2 paczki. BOARD_SLUG pusty (`BOARD_SLUG=`)
 * — strefa bez segmentu URL, tylko na środowisku, które ma board w katalogu głównym domeny; domyślnie `board`.
 */
return [

    'zone' => [
        'name' => 'board',
        'slug' => env('BOARD_SLUG', 'board'),
        'model' => Simplysmart\Board\Models\BoardAccount::class,
        'texts' => 'board',
        'views' => [
            'login' => 'polygon::auth.login',
            'code' => 'polygon::auth.code',
            'pin_setup' => 'polygon::auth.pin-setup',
            'pin' => 'polygon::auth.pin',
            'forgot_pin' => 'polygon::auth.forgot-pin',
            'unlock' => 'polygon::account.unlock',
            'security' => 'polygon::account.security',
        ],
        'mail' => [
            'views' => 'polygon::mail',
        ],
    ],

];
