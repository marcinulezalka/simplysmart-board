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

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Simplysmart\Board\Http\Controllers\VaultLinkController;
use Simplysmart\Board\Vault\VaultLinks;
use Simplysmart\Polygon\Zones\ZoneRedirects;

/*
 * Wejście do strefy (`/board` albo `/` przy pustym BOARD_SLUG): zalogowany — pulpit, gość — logowanie.
 */
Route::get('/', fn(ZoneRedirects $redirects): RedirectResponse => redirect()->to($redirects->entry()))->name('home');

/*
 * Link czasowy sejfu (Vault\VaultLinks): bez logowania, z limitem żądań; token tylko w adresie, w bazie skrót HMAC.
 */
Route::get('vault-link/{token}', VaultLinkController::class)->name('vault.link')->where('token', '[A-Za-z0-9]{' . VaultLinks::TOKEN_LENGTH . '}')->middleware('throttle:30,1');
