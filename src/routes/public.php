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

use Illuminate\Support\Facades\Route;
use Simplysmart\Board\Http\Controllers\LandingController;
use Simplysmart\Board\Http\Controllers\LandingMatchController;
use Simplysmart\Board\Http\Controllers\VaultLinkController;
use Simplysmart\Board\Vault\VaultLinks;

/*
 * Wejście do strefy (`/board` albo `/` przy pustym BOARD_SLUG): zalogowany — pulpit, gość — landing z portalem klienta
 * i logowaniem zespołu; przy BOARD_LANDING_ROOT landing jest na `/` domeny (Landing\LandingRoutes), a gość stąd idzie
 * na logowanie.
 */
Route::get('/', LandingController::class)->name('home');

/*
 * Formularz dopasowania z landingu: mail do zespołu i wynik oceny w sesji; limit żądań, pułapka na boty w formularzu.
 */
Route::post('dopasowanie', LandingMatchController::class)->name('landing.match')->middleware('throttle:5,1');

/*
 * Link czasowy sejfu (Vault\VaultLinks): bez logowania, z limitem żądań; token tylko w adresie, w bazie skrót HMAC.
 */
Route::get('vault-link/{token}', VaultLinkController::class)->name('vault.link')->where('token', '[A-Za-z0-9]{' . VaultLinks::TOKEN_LENGTH . '}')->middleware('throttle:30,1');
