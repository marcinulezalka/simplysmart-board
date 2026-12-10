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
use Simplysmart\Board\Models\VaultAccess;
use Simplysmart\Board\Models\VaultEntry;
use Simplysmart\Board\Models\VaultGrant;
use Simplysmart\Board\Models\VaultLink;
use Simplysmart\Polygon\Database\Columns;
use Simplysmart\Polygon\Database\History;
use Simplysmart\Polygon\Database\IdSlots;
use Simplysmart\Polygon\Models\Organization;

/*
 * Sejf haseł (etap 5): wpisy z sekretem zaszyfrowanym kluczem sejfu (historia każdej tabeli; w historii zostaje szyfrogram),
 * dostępy osób, dziennik dostępu (tylko dopisywanie) i linki czasowe (skrót HMAC tokenu).
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create(VaultEntry::TABLE, static function (Blueprint $table): void {
            Columns::base($table);
            $table->foreignId(Organization::FOREIGN_KEY)->constrained(Organization::TABLE)->restrictOnDelete();
            $table->foreignId(Project::FOREIGN_KEY)->constrained(Project::TABLE)->cascadeOnDelete();
            $table->string(VaultEntry::KIND, 20);
            $table->string(VaultEntry::LOGIN)->nullable();
            $table->text(VaultEntry::SECRET);
            $table->string(VaultEntry::URL, 500)->nullable();
            $table->text(VaultEntry::NOTES)->nullable();
            Columns::closing($table);
        });

        Schema::create(VaultGrant::TABLE, static function (Blueprint $table): void {
            $table->id();
            $table->foreignId(VaultEntry::FOREIGN_KEY)->constrained(VaultEntry::TABLE)->cascadeOnDelete();
            $table->foreignId(VaultGrant::ACCOUNT_ID)->constrained(BoardAccount::TABLE)->cascadeOnDelete();
            $table->string(VaultGrant::LEVEL, 10);
            $table->timestamps();
            $table->unique([VaultEntry::FOREIGN_KEY, VaultGrant::ACCOUNT_ID]);
        });

        Schema::create(VaultAccess::TABLE, static function (Blueprint $table): void {
            $table->id();
            $table->foreignId(VaultEntry::FOREIGN_KEY)->constrained(VaultEntry::TABLE)->cascadeOnDelete();
            $table->foreignId(VaultAccess::ACCOUNT_ID)->nullable()->constrained(BoardAccount::TABLE)->nullOnDelete();
            $table->string(VaultAccess::ACTION, 20);
            $table->string(VaultAccess::IP, 45)->nullable();
            $table->string(VaultAccess::USER_AGENT, 500)->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });

        Schema::create(VaultLink::TABLE, static function (Blueprint $table): void {
            $table->id();
            $table->foreignId(VaultEntry::FOREIGN_KEY)->constrained(VaultEntry::TABLE)->cascadeOnDelete();
            $table->foreignId(VaultLink::ACCOUNT_ID)->nullable()->constrained(BoardAccount::TABLE)->nullOnDelete();
            $table->string(VaultLink::TOKEN_HASH, 64)->unique();
            $table->timestamp(VaultLink::EXPIRES_AT);
            $table->timestamp(VaultLink::USED_AT)->nullable();
            $table->timestamps();
        });

        foreach ([VaultEntry::TABLE, VaultGrant::TABLE, VaultAccess::TABLE, VaultLink::TABLE] as $table) {
            app(History::class)->create($table);
        }
        app(IdSlots::class)->reserve(VaultEntry::TABLE);
    }

    public function down(): void
    {
        foreach ([VaultLink::TABLE, VaultAccess::TABLE, VaultGrant::TABLE, VaultEntry::TABLE] as $table) {
            if (Schema::hasTable($table)) {
                app(History::class)->drop($table);
            }

            Schema::dropIfExists($table);
        }
    }
};
