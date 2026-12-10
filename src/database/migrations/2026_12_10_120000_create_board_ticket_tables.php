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
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Polygon\Database\Columns;
use Simplysmart\Polygon\Database\History;
use Simplysmart\Polygon\Database\IdSlots;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;

/*
 * Zgłoszenia (etap 3): kolejki z SLA, zgłoszenia z numerem w organizacji, wątek wiadomości (unikalny `message_id`
 * maila) i kolejka domyślna projektu (`board_projects.queue_id`).
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create(TicketQueue::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Organization::FOREIGN_KEY)->constrained(Organization::TABLE)->restrictOnDelete();
            $table->string(TicketQueue::SOURCE, 20);
            $table->unsignedInteger(TicketQueue::SLA_RESPONSE_MINUTES)->nullable();
            $table->unsignedInteger(TicketQueue::SLA_RESOLVE_MINUTES)->nullable();
            $table->string(TicketQueue::SLA_CLOCK, 20);
            Columns::closing($table);
        });

        Schema::create(Ticket::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Organization::FOREIGN_KEY)->constrained(Organization::TABLE)->restrictOnDelete();
            $table->unsignedInteger(Ticket::NUMBER);
            $table->foreignId(Contractor::FOREIGN_KEY)->nullable()->constrained(Contractor::TABLE)->nullOnDelete();
            $table->foreignId(Project::FOREIGN_KEY)->nullable()->constrained(Project::TABLE)->nullOnDelete();
            $table->foreignId(TicketQueue::FOREIGN_KEY)->nullable()->constrained(TicketQueue::TABLE)->nullOnDelete();
            $table->string(Ticket::PRIORITY, 20);
            $table->foreignId(Ticket::ASSIGNEE_ID)->nullable()->constrained(BoardAccount::TABLE)->nullOnDelete();
            $table->string(Ticket::REQUESTER_EMAIL)->nullable();
            $table->timestamp(Ticket::SLA_DUE_AT)->nullable()->index();
            $table->timestamp(Ticket::FIRST_RESPONSE_AT)->nullable();
            $table->timestamp(Ticket::RESOLVED_AT)->nullable();
            Columns::closing($table);
            $table->unique([Organization::FOREIGN_KEY, Ticket::NUMBER]);
        });

        Schema::create(TicketMessage::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Ticket::FOREIGN_KEY)->constrained(Ticket::TABLE)->cascadeOnDelete();
            $table->string(TicketMessage::DIRECTION, 20);
            $table->foreignId(TicketMessage::AUTHOR_ID)->nullable()->constrained(BoardAccount::TABLE)->nullOnDelete();
            $table->string(TicketMessage::SENDER_EMAIL)->nullable();
            $table->text(TicketMessage::BODY);
            $table->string(TicketMessage::MESSAGE_ID)->nullable()->unique();
            $table->timestamp(TicketMessage::SENT_AT)->nullable();
            Columns::closing($table);
        });

        Schema::table(Project::TABLE, static function (Blueprint $table): void {
            $table->foreignId(TicketQueue::FOREIGN_KEY)->nullable()->after(Project::MANAGER_ID)->constrained(TicketQueue::TABLE)->nullOnDelete();
        });

        foreach ([TicketQueue::TABLE, Ticket::TABLE, TicketMessage::TABLE] as $table) {
            app(History::class)->create($table);
            app(IdSlots::class)->reserve($table);
        }

        app(History::class)->sync(Project::TABLE);
    }

    public function down(): void
    {
        Schema::table(Project::TABLE, static function (Blueprint $table): void {
            $table->dropConstrainedForeignId(TicketQueue::FOREIGN_KEY);
        });

        app(History::class)->sync(Project::TABLE);

        foreach ([TicketMessage::TABLE, Ticket::TABLE, TicketQueue::TABLE] as $table) {
            if (Schema::hasTable($table)) {
                app(History::class)->drop($table);
            }

            Schema::dropIfExists($table);
        }
    }
};
