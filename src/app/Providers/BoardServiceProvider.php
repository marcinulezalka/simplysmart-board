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
use Simplysmart\Board\Console\Commands\CreateBoardAccount;
use Simplysmart\Board\Console\Commands\GenerateVaultKey;
use Simplysmart\Board\Console\Commands\ImportStartDataCommand;
use Simplysmart\Board\Console\Commands\ReencryptVault;
use Simplysmart\Board\Console\Commands\SyncMailboxes;
use Simplysmart\Board\Contracts\MailboxClient;
use Simplysmart\Board\Mail\Inbox\WebklexMailboxClient;
use Simplysmart\Board\Database\Seeders\ProjectStageSeeder;
use Simplysmart\Board\Support\BoardAssets;
use Simplysmart\Polygon\Assets\PackageAssets;
use Simplysmart\Polygon\Database\PackageSeeders;
use Simplysmart\Polygon\Install\InstallFiles;
use Simplysmart\Polygon\Zones\ZoneServiceProvider;

/**
 * Provider paczki board (auto-discovery) i strefy zespołu `board` na mechanizmie stref polygon: config `board.*`,
 * migracje, widoki i teksty `board::`, plik instalacji ról i uprawnień, seeder słownika etapów projektu, katalog `public/` z buildem motywu Fluent 2
 * (Assets\PackageAssets polygonu) oraz komenda zakładania kont.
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

        $this->app->bind(MailboxClient::class, WebklexMailboxClient::class);

        if ($this->app->runningInConsole()) {
            $this->commands([CreateBoardAccount::class, ImportStartDataCommand::class, GenerateVaultKey::class, ReencryptVault::class, SyncMailboxes::class]);
            $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void {
                $minutes = $this->app->make(Repository::class)->integer(self::ZONE . '.mail.sync_minutes', 0);

                if ($minutes > 0) {
                    $schedule->command(SyncMailboxes::class)->cron('*/' . min($minutes, 59) . ' * * * *')->withoutOverlapping();
                }
            });
        }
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
