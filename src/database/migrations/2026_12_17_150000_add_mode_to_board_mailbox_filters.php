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
use Simplysmart\Board\Models\MailboxFilter;
use Simplysmart\Polygon\Database\History;

/*
 * Tryb reguły filtra skrzynki: biała lista `include` (dotychczasowe zachowanie — zakłada zgłoszenie po dopasowaniu)
 * albo czarna lista `exclude` (pomija, nawet gdy inna reguła dopasowania też pasuje; polygon\Mail\Rules —
 * Mail\Rules\MatchesMailboxRules). Istniejące reguły (białej listy sprzed tej zmiany) zostają `include`.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table(MailboxFilter::TABLE, static function (Blueprint $table): void {
            $table->string(MailboxFilter::MODE, 10)->default('include')->after(MailboxFilter::FIELD);
        });

        app(History::class)->sync(MailboxFilter::TABLE);
    }

    public function down(): void
    {
        app(History::class)->dropTriggers(MailboxFilter::TABLE);

        Schema::table(MailboxFilter::TABLE, static function (Blueprint $table): void {
            $table->dropColumn(MailboxFilter::MODE);
        });

        app(History::class)->sync(MailboxFilter::TABLE);
    }
};
