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
use Simplysmart\Board\Http\Controllers\Portal\PortalProjectsController;
use Simplysmart\Board\Http\Controllers\Portal\PortalTicketsController;
use Simplysmart\Polygon\Models\MainModel;

/*
 * Portal klienta po zalogowaniu (strefa `board_client`): `dashboard` — zgłoszenia klienta (cel po logowaniu),
 * nowe zgłoszenie, wątek z odpowiedzią i projekty. Dostęp do kontrahenta sprawdza Portal\PortalContext.
 */
Route::get('dashboard', [PortalTicketsController::class, 'index'])->name('dashboard');
Route::get('tickets/create', [PortalTicketsController::class, 'create'])->name('tickets.create');
Route::post('tickets', [PortalTicketsController::class, 'store'])->name('tickets.store')->middleware('throttle:20,1');

Route::prefix('tickets/{ticket}')->where(['ticket' => '[A-Za-z0-9]{' . MainModel::TOKEN_LENGTH . '}'])->group(static function (): void {
    Route::get('/', [PortalTicketsController::class, 'show'])->name('tickets.show');
    Route::post('replies', [PortalTicketsController::class, 'reply'])->name('tickets.reply')->middleware('throttle:30,1');
});

Route::get('projects', PortalProjectsController::class)->name('projects.index');
