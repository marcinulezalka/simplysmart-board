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
use Simplysmart\Board\Models\InboxEntry;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\MailboxFilter;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Polygon\Database\Columns;
use Simplysmart\Polygon\Database\History;
use Simplysmart\Polygon\Database\IdSlots;
use Simplysmart\Polygon\Models\Organization;

/*
 * Filtry skrzynki i dziennik Inbox: reguły decydujące, który nowy wątek maila zakłada zgłoszenie automatycznie
 * (`board_mailbox_filters` — skrzynka bez reguł zakłada każdy, zachowanie sprzed filtrów) i wpis każdego nowego
 * wątku z numerem w organizacji (`board_inbox_entries`, INB-n) — `ticket_id` null, dopóki nikt nie zarejestruje
 * zgłoszenia ręcznie.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create(MailboxFilter::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Mailbox::FOREIGN_KEY)->constrained(Mailbox::TABLE)->cascadeOnDelete();
            $table->string(MailboxFilter::FIELD, 20);
            $table->string(MailboxFilter::VALUE, 255);
            Columns::closing($table);
        });

        Schema::create(InboxEntry::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Organization::FOREIGN_KEY)->constrained(Organization::TABLE)->restrictOnDelete();
            $table->foreignId(Mailbox::FOREIGN_KEY)->constrained(Mailbox::TABLE)->cascadeOnDelete();
            $table->unsignedInteger(InboxEntry::NUMBER);
            $table->foreignId(Ticket::FOREIGN_KEY)->nullable()->constrained(Ticket::TABLE)->nullOnDelete();
            $table->text(InboxEntry::SENDER_EMAIL)->nullable();
            $table->string(InboxEntry::SENDER_EMAIL_HASH, 64)->nullable()->index();
            $table->string(InboxEntry::SUBJECT, 255);
            $table->mediumText(InboxEntry::BODY);
            $table->string(InboxEntry::MESSAGE_ID)->nullable()->unique();
            $table->timestamp(InboxEntry::RECEIVED_AT)->nullable();
            Columns::closing($table);
            $table->unique([Organization::FOREIGN_KEY, InboxEntry::NUMBER]);
        });

        foreach ([MailboxFilter::TABLE, InboxEntry::TABLE] as $table) {
            app(History::class)->create($table);
            app(IdSlots::class)->reserve($table);
        }
    }

    public function down(): void
    {
        foreach ([InboxEntry::TABLE, MailboxFilter::TABLE] as $table) {
            if (Schema::hasTable($table)) {
                app(History::class)->drop($table);
            }

            Schema::dropIfExists($table);
        }
    }
};
