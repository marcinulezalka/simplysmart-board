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

namespace Simplysmart\Board\Models;

use Simplysmart\Polygon\Contracts\DictionaryEntry;
use Simplysmart\Polygon\Models\Concerns\HasI18n;
use Simplysmart\Polygon\Models\DataModel;

/**
 * Etap projektu (`board_project_stages`): słownik z seedera paczki (Database\Seeders\ProjectStageSeeder) z kodem
 * i tłumaczeniami nazwy w `json_i18n`; kolejność listy z `sort_order`.
 *
 * @property string $code
 */
final class ProjectStage extends DataModel implements DictionaryEntry
{
    use HasI18n;

    public const string TABLE = 'board_project_stages';

    public const string FOREIGN_KEY = 'stage_id';

    public const string CODE = 'code';

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true];

    public static function codeColumn(): string
    {
        return self::CODE;
    }

    public function translationFallback(): string
    {
        return $this->code;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [self::CODE => 'string'];
    }
}
