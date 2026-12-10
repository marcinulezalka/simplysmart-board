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
use Simplysmart\Board\Models\ClientAccount;
use Simplysmart\Board\Models\PortalAccess;
use Simplysmart\Board\Providers\ClientPortalServiceProvider;
use Simplysmart\Polygon\Database\History;
use Simplysmart\Polygon\Database\ZoneTables;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;

/*
 * Portal klienta (etap 8): tabele strefy `board_client` (konta, kody logowania, sesje, zaufane urządzenia) i dostęp
 * konta do kontrahenta organizacji (z historią).
 */
return new class extends Migration {
    public function up(): void
    {
        app(ZoneTables::class)->create(ClientPortalServiceProvider::ZONE);

        Schema::create(PortalAccess::TABLE, static function (Blueprint $table): void {
            $table->id();
            $table->foreignId(Organization::FOREIGN_KEY)->constrained(Organization::TABLE)->restrictOnDelete();
            $table->foreignId(Contractor::FOREIGN_KEY)->constrained(Contractor::TABLE)->cascadeOnDelete();
            $table->foreignId(PortalAccess::ACCOUNT_ID)->unique()->constrained(ClientAccount::TABLE)->cascadeOnDelete();
            $table->timestamps();
        });

        app(History::class)->create(PortalAccess::TABLE);
    }

    public function down(): void
    {
        if (Schema::hasTable(PortalAccess::TABLE)) {
            app(History::class)->drop(PortalAccess::TABLE);
        }

        Schema::dropIfExists(PortalAccess::TABLE);
        app(ZoneTables::class)->drop(ClientPortalServiceProvider::ZONE);
    }
};
