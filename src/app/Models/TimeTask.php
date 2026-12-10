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

use Simplysmart\Board\Models\Relations\BelongsToAccount;
use Simplysmart\Board\Models\Relations\BelongsToProject;
use Simplysmart\Board\Models\Relations\HasTimeSegments;
use Simplysmart\Polygon\Models\DataModel;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Models\Relations\BelongsToOrganization;

/**
 * Zadanie czasu pracy (`board_time_tasks`): konto, projekt i dzień pracy (`work_date` w strefie aplikacji); `name` to
 * tytuł, `title_key` — tytuł znormalizowany (małe litery, pojedyncze spacje), unikalny z kontem, projektem i dniem:
 * ponowny start tego samego zadania tego dnia dopisuje segment zamiast duplikatu. Zapis: Time\TimeTracker.
 *
 * @property int $organization_id
 * @property int $account_id
 * @property int $project_id
 * @property \Carbon\CarbonImmutable $work_date
 * @property string $title_key
 * @property-read Project|null $project
 * @property-read \Illuminate\Database\Eloquent\Collection<int, TimeSegment> $segments
 */
final class TimeTask extends DataModel
{
    use BelongsToAccount;
    use BelongsToOrganization;
    use BelongsToProject;
    use HasTimeSegments;

    public const string TABLE = 'board_time_tasks';

    public const string FOREIGN_KEY = 'task_id';

    public const string ACCOUNT_ID = 'account_id';

    public const string WORK_DATE = 'work_date';

    public const string TITLE_KEY = 'title_key';

    /** Najdłuższy tytuł zadania. */
    public const int TITLE_MAX_LENGTH = 255;

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true];

    /**
     * Tytuł znormalizowany do porównań („dopisz segment”).
     */
    public static function titleKey(string $title): string
    {
        return mb_strtolower((string) preg_replace('/\s+/u', ' ', trim($title)));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Organization::FOREIGN_KEY => 'integer',
            self::ACCOUNT_ID => 'integer',
            Project::FOREIGN_KEY => 'integer',
            self::WORK_DATE => 'immutable_date',
            self::TITLE_KEY => 'string',
        ];
    }
}
