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

use Simplysmart\Board\Models\Relations\BelongsToAuthor;
use Simplysmart\Board\Models\Relations\BelongsToProject;
use Simplysmart\Polygon\Models\DataModel;

/**
 * Notatka projektu (`board_project_notes`): autor (konto strefy, null po usunięciu konta), treść; `name` to początek
 * treści do list i dziennika zdarzeń.
 *
 * @property int $project_id
 * @property int|null $author_id
 * @property string $body
 */
final class ProjectNote extends DataModel
{
    use BelongsToAuthor;
    use BelongsToProject;

    public const string TABLE = 'board_project_notes';

    public const string AUTHOR_ID = 'author_id';

    public const string BODY = 'body';

    /** Najdłuższa notatka. */
    public const int BODY_MAX_LENGTH = 10000;

    /** Długość nazwy notatki (początek treści). */
    public const int NAME_LENGTH = 80;

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [Project::FOREIGN_KEY => 'integer', self::AUTHOR_ID => 'integer', self::BODY => 'string'];
    }
}
