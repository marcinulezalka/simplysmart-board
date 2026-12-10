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

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Polygon\Database\Columns;
use Simplysmart\Polygon\Database\History;
use Simplysmart\Polygon\Database\IdSlots;
use Simplysmart\Polygon\Models\Organization;

/*
 * Skrzynka IMAP organizacji (etap 6): jedna na organizację, hasło szyfrowane castem `encrypted`, kolejka nowych
 * zgłoszeń, stan ostatniej synchronizacji.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create(Mailbox::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Organization::FOREIGN_KEY)->unique()->constrained(Organization::TABLE)->restrictOnDelete();
            $table->foreignId(TicketQueue::FOREIGN_KEY)->constrained(TicketQueue::TABLE)->restrictOnDelete();
            $table->string(Mailbox::HOST);
            $table->unsignedSmallInteger(Mailbox::PORT);
            $table->string(Mailbox::ENCRYPTION, 10)->nullable();
            $table->string(Mailbox::USERNAME);
            $table->text(Mailbox::PASSWORD);
            $table->string(Mailbox::FOLDER, 100);
            $table->timestamp(Mailbox::LAST_SYNCED_AT)->nullable();
            $table->string(Mailbox::LAST_ERROR, Mailbox::ERROR_LENGTH)->nullable();
            Columns::closing($table);
        });

        app(History::class)->create(Mailbox::TABLE);
        app(IdSlots::class)->reserve(Mailbox::TABLE);
    }

    public function down(): void
    {
        if (Schema::hasTable(Mailbox::TABLE)) {
            app(History::class)->drop(Mailbox::TABLE);
        }

        Schema::dropIfExists(Mailbox::TABLE);
    }
};
