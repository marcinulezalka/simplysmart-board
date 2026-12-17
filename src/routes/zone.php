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
use Simplysmart\Board\Http\Controllers\DashboardController;
use Simplysmart\Board\Http\Controllers\InboxController;
use Simplysmart\Board\Http\Controllers\MilestonesController;
use Simplysmart\Board\Http\Controllers\ProjectNotesController;
use Simplysmart\Board\Http\Controllers\ProjectsController;
use Simplysmart\Board\Http\Controllers\MailboxController;
use Simplysmart\Board\Http\Controllers\MailboxFilterController;
use Simplysmart\Board\Http\Controllers\PortalAccessController;
use Simplysmart\Board\Http\Controllers\QueuesController;
use Simplysmart\Board\Http\Controllers\SettingsController;
use Simplysmart\Board\Http\Controllers\TicketMessagesController;
use Simplysmart\Board\Http\Controllers\TicketsController;
use Simplysmart\Board\Http\Controllers\TicketStateController;
use Simplysmart\Board\Http\Controllers\TimeController;
use Simplysmart\Board\Http\Controllers\VaultController;
use Simplysmart\Polygon\Models\MainModel;
use Simplysmart\Polygon\Zones\ZonePermission;

/*
 * Ekrany po zalogowaniu (strefa `board`): `dashboard` to cel po logowaniu; każda sekcja z uprawnieniem trasy
 * z Enums\BoardPermission (`ZonePermission::middleware()`) — pasek boczny pokazuje tylko sekcje, które konto otworzy.
 */
Route::get('dashboard', DashboardController::class)->name('dashboard');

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

Route::middleware(ZonePermission::middleware(BoardPermission::TicketsView))->group(static function (): void {
    Route::get('tickets', [TicketsController::class, 'index'])->name('tickets.index');
    Route::get('tickets/{ticket}', [TicketsController::class, 'show'])->name('tickets.show')->where('ticket', '[A-Za-z0-9]{64}');
    Route::get('inbox', [InboxController::class, 'index'])->name('inbox.index');
});

Route::middleware(ZonePermission::middleware(BoardPermission::TicketsManage))->group(static function (): void {
    Route::get('tickets/create', [TicketsController::class, 'create'])->name('tickets.create');
    Route::post('tickets', [TicketsController::class, 'store'])->name('tickets.store');
    Route::post('tickets/{ticket}/messages', [TicketMessagesController::class, 'store'])->name('tickets.messages.store');
    Route::patch('tickets/{ticket}/assignee', [TicketStateController::class, 'assign'])->name('tickets.assign');
    Route::patch('tickets/{ticket}/resolve', [TicketStateController::class, 'resolve'])->name('tickets.resolve');
    Route::patch('tickets/{ticket}/reopen', [TicketStateController::class, 'reopen'])->name('tickets.reopen');
    Route::post('inbox/{entry}/register', [InboxController::class, 'register'])->name('inbox.register')->whereNumber('entry');
});

Route::middleware(ZonePermission::middleware(BoardPermission::SettingsManage))->group(static function (): void {
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('settings/queues/create', [QueuesController::class, 'create'])->name('settings.queues.create');
    Route::post('settings/queues', [QueuesController::class, 'store'])->name('settings.queues.store');
    Route::get('settings/queues/{queue}/edit', [QueuesController::class, 'edit'])->name('settings.queues.edit');
    Route::put('settings/queues/{queue}', [QueuesController::class, 'update'])->name('settings.queues.update');
    Route::get('settings/mail', [MailboxController::class, 'edit'])->name('settings.mail.edit');
    Route::put('settings/mail', [MailboxController::class, 'update'])->name('settings.mail.update');
    Route::post('settings/mail/test', [MailboxController::class, 'test'])->name('settings.mail.test')->middleware('throttle:10,1');
    Route::post('settings/mail/sync', [MailboxController::class, 'sync'])->name('settings.mail.sync')->middleware('throttle:10,1');
    Route::post('settings/mail/filters', [MailboxFilterController::class, 'store'])->name('settings.mail.filters.store');
    Route::delete('settings/mail/filters/{filter}', [MailboxFilterController::class, 'destroy'])->name('settings.mail.filters.destroy')->whereNumber('filter');
    Route::get('settings/portal', [PortalAccessController::class, 'index'])->name('settings.portal.index');
    Route::post('settings/portal', [PortalAccessController::class, 'store'])->name('settings.portal.store');
    Route::delete('settings/portal/{access}', [PortalAccessController::class, 'destroy'])->name('settings.portal.destroy')->whereNumber('access');
});

Route::middleware(ZonePermission::middleware(BoardPermission::TimeTrack))->group(static function (): void {
    Route::get('time', [TimeController::class, 'index'])->name('time.index');
    Route::get('time/state', [TimeController::class, 'state'])->name('time.state');
    Route::post('time/start', [TimeController::class, 'start'])->name('time.start');
    Route::post('time/stop', [TimeController::class, 'stop'])->name('time.stop');
    Route::patch('time/segments/{segment}', [TimeController::class, 'update'])->name('time.segments.update')->where('segment', '[A-Za-z0-9]{64}');
    Route::delete('time/segments/{segment}', [TimeController::class, 'destroy'])->name('time.segments.destroy')->where('segment', '[A-Za-z0-9]{64}');
});

Route::middleware(ZonePermission::middleware(BoardPermission::VaultView))->group(static function (): void {
    Route::get('vault', [VaultController::class, 'index'])->name('vault.index');

    Route::prefix('vault/{entry}')->where(['entry' => '[A-Za-z0-9]{' . MainModel::TOKEN_LENGTH . '}'])->group(static function (): void {
        Route::get('/', [VaultController::class, 'show'])->name('vault.show');
        Route::get('edit', [VaultController::class, 'edit'])->name('vault.edit');
        Route::put('/', [VaultController::class, 'update'])->name('vault.update');
        Route::post('reveal', [VaultController::class, 'reveal'])->name('vault.reveal')->middleware('throttle:20,1');
        Route::post('copied', [VaultController::class, 'copied'])->name('vault.copied');
        Route::post('links', [VaultController::class, 'link'])->name('vault.links.store');
    });
});

Route::middleware(ZonePermission::middleware(BoardPermission::VaultManage))->group(static function (): void {
    Route::get('vault-entries/create', [VaultController::class, 'create'])->name('vault.create');
    Route::post('vault', [VaultController::class, 'store'])->name('vault.store');
});
