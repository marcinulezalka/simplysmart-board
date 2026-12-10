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
use Simplysmart\Board\Models\TimeSegment;
use Simplysmart\Board\Models\TimeTask;
use Simplysmart\Polygon\Database\Columns;
use Simplysmart\Polygon\Database\History;
use Simplysmart\Polygon\Database\IdSlots;
use Simplysmart\Polygon\Models\Organization;

/*
 * Czas pracy (etap 4): zadania dnia (unikalne konto + projekt + dzień + tytuł znormalizowany) i ich segmenty.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create(TimeTask::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Organization::FOREIGN_KEY)->constrained(Organization::TABLE)->restrictOnDelete();
            $table->foreignId(TimeTask::ACCOUNT_ID)->constrained(BoardAccount::TABLE)->cascadeOnDelete();
            $table->foreignId(Project::FOREIGN_KEY)->constrained(Project::TABLE)->cascadeOnDelete();
            $table->date(TimeTask::WORK_DATE);
            $table->string(TimeTask::TITLE_KEY);
            Columns::closing($table);
            $table->unique([TimeTask::ACCOUNT_ID, Project::FOREIGN_KEY, TimeTask::WORK_DATE, TimeTask::TITLE_KEY], 'board_time_tasks_day_unique');
            $table->index([Organization::FOREIGN_KEY, TimeTask::WORK_DATE]);
        });

        Schema::create(TimeSegment::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(TimeTask::FOREIGN_KEY)->constrained(TimeTask::TABLE)->cascadeOnDelete();
            $table->timestamp(TimeSegment::STARTED_AT);
            $table->timestamp(TimeSegment::ENDED_AT)->nullable()->index();
            Columns::closing($table);
        });

        foreach ([TimeTask::TABLE, TimeSegment::TABLE] as $table) {
            app(History::class)->create($table);
            app(IdSlots::class)->reserve($table);
        }
    }

    public function down(): void
    {
        foreach ([TimeSegment::TABLE, TimeTask::TABLE] as $table) {
            if (Schema::hasTable($table)) {
                app(History::class)->drop($table);
            }

            Schema::dropIfExists($table);
        }
    }
};
