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

/*
 * Ekrany po zalogowaniu (strefa `board`): `dashboard` to cel po logowaniu. Kolejne sekcje dostają uprawnienie trasy
 * z Enums\BoardPermission (`ZonePermission::middleware()`).
 */
Route::view('dashboard', 'board::home.dashboard')->name('dashboard');
