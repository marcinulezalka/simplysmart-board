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
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Polygon\Database\History;

/*
 * Adresy zgłaszającego i nadawcy szyfrowane w bazie (cast `encrypted` — szyfrogram dłuższy od adresu, stąd `text`)
 * z indeksem ślepym HMAC obok (Models\Concerns\IndexesEncryptedEmails). Adresy zapisane wcześniej jawnie szyfruje
 * komenda `board:emails:encrypt` (migracja zmienia tylko schemat).
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table(Ticket::TABLE, static function (Blueprint $table): void {
            $table->text(Ticket::REQUESTER_EMAIL)->nullable()->change();
            $table->string(Ticket::REQUESTER_EMAIL_HASH, 64)->nullable()->after(Ticket::REQUESTER_EMAIL)->index();
        });

        Schema::table(TicketMessage::TABLE, static function (Blueprint $table): void {
            $table->text(TicketMessage::SENDER_EMAIL)->nullable()->change();
            $table->string(TicketMessage::SENDER_EMAIL_HASH, 64)->nullable()->after(TicketMessage::SENDER_EMAIL)->index();
        });

        app(History::class)->sync(Ticket::TABLE);
        app(History::class)->sync(TicketMessage::TABLE);
    }

    public function down(): void
    {
        app(History::class)->dropTriggers(Ticket::TABLE);
        app(History::class)->dropTriggers(TicketMessage::TABLE);

        Schema::table(Ticket::TABLE, static function (Blueprint $table): void {
            $table->dropIndex([Ticket::REQUESTER_EMAIL_HASH]);
            $table->dropColumn(Ticket::REQUESTER_EMAIL_HASH);
            $table->string(Ticket::REQUESTER_EMAIL)->nullable()->change();
        });

        Schema::table(TicketMessage::TABLE, static function (Blueprint $table): void {
            $table->dropIndex([TicketMessage::SENDER_EMAIL_HASH]);
            $table->dropColumn(TicketMessage::SENDER_EMAIL_HASH);
            $table->string(TicketMessage::SENDER_EMAIL)->nullable()->change();
        });

        app(History::class)->sync(Ticket::TABLE);
        app(History::class)->sync(TicketMessage::TABLE);
    }
};
