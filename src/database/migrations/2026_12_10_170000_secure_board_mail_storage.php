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
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Polygon\Database\History;

/*
 * Bezpieczna poczta: katalog archiwum skrzynki (przetworzone wiadomości przenoszone ze skrzynki) i treść wiadomości
 * zgłoszeń szyfrowana w bazie (cast `encrypted` — szyfrogram dłuższy od tekstu, stąd `mediumText`).
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table(Mailbox::TABLE, static function (Blueprint $table): void {
            $table->string(Mailbox::ARCHIVE_FOLDER, 100)->nullable()->after(Mailbox::FOLDER);
        });

        Schema::table(TicketMessage::TABLE, static function (Blueprint $table): void {
            $table->mediumText(TicketMessage::BODY)->change();
        });

        app(History::class)->sync(Mailbox::TABLE);
        app(History::class)->sync(TicketMessage::TABLE);
    }

    public function down(): void
    {
        app(History::class)->dropTriggers(Mailbox::TABLE);
        app(History::class)->dropTriggers(TicketMessage::TABLE);

        Schema::table(Mailbox::TABLE, static function (Blueprint $table): void {
            $table->dropColumn(Mailbox::ARCHIVE_FOLDER);
        });

        Schema::table(TicketMessage::TABLE, static function (Blueprint $table): void {
            $table->text(TicketMessage::BODY)->change();
        });

        app(History::class)->sync(Mailbox::TABLE);
        app(History::class)->sync(TicketMessage::TABLE);
    }
};
