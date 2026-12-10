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

use Simplysmart\Board\Models\Relations\BelongsToProject;
use Simplysmart\Polygon\Models\DataModel;

/**
 * Kamień milowy projektu (`board_milestones`): nazwa, termin i chwila ukończenia (null — otwarty).
 *
 * @property int $project_id
 * @property \Carbon\CarbonImmutable|null $due_on
 * @property \Carbon\CarbonImmutable|null $completed_at
 */
final class Milestone extends DataModel
{
    use BelongsToProject;

    public const string TABLE = 'board_milestones';

    public const string DUE_ON = 'due_on';

    public const string COMPLETED_AT = 'completed_at';

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true];

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [Project::FOREIGN_KEY => 'integer', self::DUE_ON => 'immutable_date', self::COMPLETED_AT => 'immutable_datetime'];
    }
}
