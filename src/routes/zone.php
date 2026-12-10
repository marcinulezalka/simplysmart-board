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
use Simplysmart\Board\Enums\BoardPermission;
use Simplysmart\Board\Http\Controllers\ClientsController;
use Simplysmart\Board\Http\Controllers\MilestonesController;
use Simplysmart\Board\Http\Controllers\ProjectNotesController;
use Simplysmart\Board\Http\Controllers\ProjectsController;
use Simplysmart\Polygon\Zones\ZonePermission;

/*
 * Ekrany po zalogowaniu (strefa `board`): `dashboard` to cel po logowaniu; każda sekcja z uprawnieniem trasy
 * z Enums\BoardPermission (`ZonePermission::middleware()`) — pasek boczny pokazuje tylko sekcje, które konto otworzy.
 */
Route::view('dashboard', 'board::home.dashboard')->name('dashboard');

Route::middleware(ZonePermission::middleware(BoardPermission::ProjectsView))->group(static function (): void {
    Route::get('projects', [ProjectsController::class, 'index'])->name('projects.index');
    Route::get('projects/{project}', [ProjectsController::class, 'show'])->name('projects.show')->where('project', '[A-Za-z0-9]{64}');
    Route::post('projects/{project}/notes', [ProjectNotesController::class, 'store'])->name('projects.notes.store');
});

Route::middleware(ZonePermission::middleware(BoardPermission::ProjectsManage))->group(static function (): void {
    Route::get('projects/create', [ProjectsController::class, 'create'])->name('projects.create');
    Route::post('projects', [ProjectsController::class, 'store'])->name('projects.store');
    Route::get('projects/{project}/edit', [ProjectsController::class, 'edit'])->name('projects.edit');
    Route::put('projects/{project}', [ProjectsController::class, 'update'])->name('projects.update');
    Route::post('projects/{project}/milestones', [MilestonesController::class, 'store'])->name('projects.milestones.store');
    Route::patch('projects/{project}/milestones/{milestone}', [MilestonesController::class, 'toggle'])->name('projects.milestones.toggle');
});

Route::get('clients', [ClientsController::class, 'index'])->name('clients.index')->middleware(ZonePermission::middleware(BoardPermission::ClientsView));

Route::middleware(ZonePermission::middleware(BoardPermission::ClientsManage))->group(static function (): void {
    Route::get('clients/create', [ClientsController::class, 'create'])->name('clients.create');
    Route::post('clients', [ClientsController::class, 'store'])->name('clients.store');
});
