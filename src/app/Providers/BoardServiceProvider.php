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

namespace Simplysmart\Board\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Config\Repository;
use Illuminate\Contracts\Foundation\CachesRoutes;
use Simplysmart\Board\Console\Commands\CreateBoardAccount;
use Simplysmart\Board\Console\Commands\EncryptTicketEmails;
use Simplysmart\Board\Console\Commands\GenerateVaultKey;
use Simplysmart\Board\Console\Commands\ImportStartDataCommand;
use Simplysmart\Board\Console\Commands\ReencryptVault;
use Simplysmart\Board\Console\Commands\SyncMailboxes;
use Simplysmart\Board\Database\Seeders\ProjectStageSeeder;
use Simplysmart\Board\Landing\LandingRoutes;
use Simplysmart\Board\Support\BoardAssets;
use Simplysmart\Polygon\Assets\PackageAssets;
use Simplysmart\Polygon\Contracts\ZoneRegistry;
use Simplysmart\Polygon\Database\PackageSeeders;
use Simplysmart\Polygon\Install\InstallFiles;
use Simplysmart\Polygon\Zones\ZoneDefinitionFactory;
use Simplysmart\Polygon\Zones\ZoneGuardRegistrar;
use Simplysmart\Polygon\Zones\ZoneMiddlewareRegistrar;
use Simplysmart\Polygon\Zones\ZoneRouteRegistrar;
use Simplysmart\Polygon\Zones\ZoneServiceProvider;

/**
 * Provider paczki board (auto-discovery) i strefy zespołu `board` na mechanizmie stref polygon: config `board.*`,
 * migracje, widoki i teksty `board::`, plik instalacji ról i uprawnień, seeder słownika etapów projektu, katalog `public/` z buildem motywu ModernGrad
 * (Assets\PackageAssets polygonu) oraz komenda zakładania kont. Przy `BOARD_LANDING_ROOT=true` landing dostaje stronę
 * główną domeny (Landing\LandingRoutes), a strefa zostaje pod swoim slugiem.
 */
final class BoardServiceProvider extends ZoneServiceProvider
{
    public const string ZONE = 'board';

    public const string ROOT = __DIR__ . '/../..';

    public function register(): void
    {
        $this->mergeConfigFrom(self::ROOT . '/config/board.php', self::ZONE);
        $this->loadMigrationsFrom(self::ROOT . '/database/migrations');
        $this->loadViewsFrom(self::ROOT . '/resources/views', self::ZONE);
        $this->loadTranslationsFrom(self::ROOT . '/lang', self::ZONE);
        $this->callAfterResolving(InstallFiles::class, static fn(InstallFiles $files) => $files->add(self::ROOT . '/database/install/board.json'));
        $this->callAfterResolving(PackageAssets::class, static fn(PackageAssets $assets) => $assets->add(self::ZONE, BoardAssets::PUBLIC_PATH));
        $this->callAfterResolving(PackageSeeders::class, static fn(PackageSeeders $seeders) => $seeders->add(ProjectStageSeeder::class));

        if ($this->app->runningInConsole()) {
            $this->commands([CreateBoardAccount::class, EncryptTicketEmails::class, ImportStartDataCommand::class, GenerateVaultKey::class, ReencryptVault::class, SyncMailboxes::class]);
            $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void {
                $minutes = $this->app->make(Repository::class)->integer(self::ZONE . '.mail.sync_minutes', 0);

                if ($minutes > 0) {
                    $schedule->command(SyncMailboxes::class)->cron('*/' . min($minutes, 59) . ' * * * *')->withoutOverlapping();
                }
            });
        }
    }

    /**
     * Strefa polygonu, a przy landingu na stronie głównej domeny także jego `GET /` — przywracane po trasach aplikacji,
     * więc stockowa `/` projektu go nie przesłania.
     */
    public function boot(
        ZoneDefinitionFactory $factory,
        ZoneRegistry $zones,
        ZoneGuardRegistrar $guards,
        ZoneMiddlewareRegistrar $middleware,
        ZoneRouteRegistrar $routes,
    ): void {
        parent::boot($factory, $zones, $guards, $middleware, $routes);

        $landing = $this->app->make(LandingRoutes::class);

        if (! $landing->atRoot() || ($this->app instanceof CachesRoutes && $this->app->routesAreCached())) {
            return;
        }

        $root = $landing->register();
        $this->app->booted(static fn() => $routes->claimRoot($root));
    }

    protected function routeNamePrefix(): string
    {
        return self::ZONE;
    }

    protected function zoneConfig(): array
    {
        return $this->app->make(Repository::class)->array(self::ZONE . '.zone', []);
    }

    protected function routesPath(): string
    {
        return self::ROOT . '/routes';
    }
}
