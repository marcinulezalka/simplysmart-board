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
use Simplysmart\Board\Models\Milestone;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\ProjectMember;
use Simplysmart\Board\Models\ProjectNote;
use Simplysmart\Board\Models\ProjectStage;
use Simplysmart\Polygon\Database\Columns;
use Simplysmart\Polygon\Database\History;
use Simplysmart\Polygon\Database\IdSlots;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;

/**
 * Projekty (etap 2): słownik etapów, projekty klientów (kontrahentów polygonu), zespół, kamienie milowe i notatki.
 * Każda tabela z historią; tabele z kolumnami standardowymi także z pulą id.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create(ProjectStage::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->string(ProjectStage::CODE, 40)->unique();
            Columns::closing($table, i18n: true);
        });

        Schema::create(Project::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Organization::FOREIGN_KEY)->constrained(Organization::TABLE)->restrictOnDelete();
            $table->foreignId(Contractor::FOREIGN_KEY)->nullable()->constrained(Contractor::TABLE)->nullOnDelete();
            $table->string(Project::CODE, Project::CODE_MAX_LENGTH);
            $table->foreignId(ProjectStage::FOREIGN_KEY)->nullable()->constrained(ProjectStage::TABLE)->nullOnDelete();
            $table->foreignId(Project::MANAGER_ID)->nullable()->constrained(BoardAccount::TABLE)->nullOnDelete();
            $table->date(Project::STARTS_ON)->nullable();
            $table->date(Project::DUE_ON)->nullable();
            $table->unsignedBigInteger(Project::BUDGET)->nullable();
            $table->unsignedInteger(Project::HOURLY_RATE)->nullable();
            $table->text(Project::DESCRIPTION)->nullable();
            Columns::closing($table);
            $table->unique([Organization::FOREIGN_KEY, Project::CODE]);
        });

        Schema::create(ProjectMember::TABLE, static function (Blueprint $table): void {
            $table->id();
            $table->foreignId(Project::FOREIGN_KEY)->constrained(Project::TABLE)->cascadeOnDelete();
            $table->foreignId(ProjectMember::ACCOUNT_ID)->constrained(BoardAccount::TABLE)->cascadeOnDelete();
            $table->string(ProjectMember::ROLE, 100)->nullable();
            $table->timestamps();
            $table->unique([Project::FOREIGN_KEY, ProjectMember::ACCOUNT_ID]);
        });

        Schema::create(Milestone::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Project::FOREIGN_KEY)->constrained(Project::TABLE)->cascadeOnDelete();
            $table->date(Milestone::DUE_ON)->nullable();
            $table->timestamp(Milestone::COMPLETED_AT)->nullable();
            Columns::closing($table);
        });

        Schema::create(ProjectNote::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Project::FOREIGN_KEY)->constrained(Project::TABLE)->cascadeOnDelete();
            $table->foreignId(ProjectNote::AUTHOR_ID)->nullable()->constrained(BoardAccount::TABLE)->nullOnDelete();
            $table->text(ProjectNote::BODY);
            Columns::closing($table);
        });

        foreach ([ProjectStage::TABLE, Project::TABLE, ProjectMember::TABLE, Milestone::TABLE, ProjectNote::TABLE] as $table) {
            app(History::class)->create($table);
        }

        foreach ([ProjectStage::TABLE, Project::TABLE, Milestone::TABLE, ProjectNote::TABLE] as $table) {
            app(IdSlots::class)->reserve($table);
        }
    }

    public function down(): void
    {
        foreach ([ProjectNote::TABLE, Milestone::TABLE, ProjectMember::TABLE, Project::TABLE, ProjectStage::TABLE] as $table) {
            if (Schema::hasTable($table)) {
                app(History::class)->drop($table);
            }

            Schema::dropIfExists($table);
        }
    }
};
