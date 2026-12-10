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
use Simplysmart\Board\Enums\VaultAccessLevel;
use Simplysmart\Board\Models\Relations\BelongsToAccount;

/**
 * Dostęp osoby do wpisu sejfu (`board_vault_grants`, tabela łącząca): konto i poziom (podgląd / edycja). Bez wpisu
 * wpis widzi zespół projektu (z `vault.view`) i osoby z `vault.manage`.
 *
 * @property int $id
 * @property int $entry_id
 * @property int $account_id
 * @property VaultAccessLevel $level
 */
final class VaultGrant extends Model
{
    use BelongsToAccount;

    public const string TABLE = 'board_vault_grants';

    public const string ACCOUNT_ID = 'account_id';

    public const string LEVEL = 'level';

    protected $table = self::TABLE;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [VaultEntry::FOREIGN_KEY => 'integer', self::ACCOUNT_ID => 'integer', self::LEVEL => VaultAccessLevel::class];
    }
}
