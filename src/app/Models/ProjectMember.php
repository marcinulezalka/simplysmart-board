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

use Illuminate\Database\Eloquent\Model;
use Simplysmart\Board\Models\Relations\BelongsToAccount;
use Simplysmart\Board\Models\Relations\BelongsToProject;
use Simplysmart\Polygon\Database\ColumnNames;

/**
 * Członek zespołu projektu (tabela łącząca `board_project_members`, bez kolumn standardowych, z historią): konto strefy
 * i jego rola w projekcie (opis, np. „frontend”); uprawnienia daje rola strefy, nie ta kolumna.
 *
 * @property int $id
 * @property int $project_id
 * @property int $account_id
 * @property string|null $role
 */
final class ProjectMember extends Model
{
    use BelongsToAccount;
    use BelongsToProject;

    public const string TABLE = 'board_project_members';

    public const string ACCOUNT_ID = 'account_id';

    public const string ROLE = 'role';

    protected $table = self::TABLE;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            ColumnNames::ID => 'integer',
            Project::FOREIGN_KEY => 'integer',
            self::ACCOUNT_ID => 'integer',
            self::ROLE => 'string',
            ColumnNames::CREATED_AT => 'datetime',
            ColumnNames::UPDATED_AT => 'datetime',
        ];
    }
}
