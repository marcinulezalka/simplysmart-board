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

namespace Simplysmart\Board\Database\Seeders;

use Illuminate\Database\Seeder;
use Simplysmart\Board\Models\ProjectStage;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Database\IdSlots;

/**
 * Słownik etapów projektu (idempotentny: etap szukany po kodzie, nowy dostaje id z puli seederów); uruchamiany przez
 * `db:seed` (Database\PackageSeeders polygonu).
 */
final class ProjectStageSeeder extends Seeder
{
    /**
     * Etapy w kolejności listy: kod => [nazwa pl, nazwa en].
     *
     * @var array<string, array{string, string}>
     */
    public const array DEFAULTS = [
        'analysis' => ['Analiza', 'Analysis'],
        'design' => ['Projektowanie', 'Design'],
        'development' => ['Realizacja', 'Development'],
        'testing' => ['Testy', 'Testing'],
        'deployment' => ['Wdrożenie', 'Deployment'],
        'maintenance' => ['Utrzymanie', 'Maintenance'],
    ];

    public function __construct(
        private readonly IdSlots $slots,
    ) {}

    public function run(): void
    {
        $order = 0;

        foreach (self::DEFAULTS as $code => [$polish, $english]) {
            $order += 10;

            if (ProjectStage::withTrashed()->where(ProjectStage::CODE, $code)->exists()) {
                continue;
            }

            (new ProjectStage())->forceFill([
                ColumnNames::ID => $this->slots->next(ProjectStage::TABLE),
                ColumnNames::NAME => $polish,
                ProjectStage::CODE => $code,
                ColumnNames::IS_ACTIVE => true,
                ColumnNames::SORT_ORDER => $order,
                ColumnNames::JSON_I18N => ['pl' => $polish, 'en' => $english],
            ])->save();
        }
    }
}
