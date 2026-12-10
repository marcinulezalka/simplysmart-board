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

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Simplysmart\Board\Models\Relations\BelongsToAccount;

/**
 * Link czasowy do wpisu sejfu (`board_vault_links`): skrót HMAC tokenu (sam token nie trafia do bazy), autor, termin
 * ważności (najwyżej 24 h) i chwila pierwszego otwarcia — link wygasa przy pierwszym z dwóch zdarzeń.
 *
 * @property int $id
 * @property int $entry_id
 * @property int|null $account_id
 * @property string $token_hash
 * @property CarbonImmutable $expires_at
 * @property CarbonImmutable|null $used_at
 * @property-read VaultEntry $entry
 */
final class VaultLink extends Model
{
    use BelongsToAccount;

    public const string TABLE = 'board_vault_links';

    public const string ACCOUNT_ID = 'account_id';

    public const string TOKEN_HASH = 'token_hash';

    public const string EXPIRES_AT = 'expires_at';

    public const string USED_AT = 'used_at';

    protected $table = self::TABLE;

    /**
     * @return BelongsTo<VaultEntry, $this>
     */
    public function entry(): BelongsTo
    {
        return $this->belongsTo(VaultEntry::class, VaultEntry::FOREIGN_KEY);
    }

    public function isUsable(CarbonImmutable $at): bool
    {
        return $this->used_at === null && $this->expires_at > $at;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            VaultEntry::FOREIGN_KEY => 'integer',
            self::ACCOUNT_ID => 'integer',
            self::TOKEN_HASH => 'string',
            self::EXPIRES_AT => 'immutable_datetime',
            self::USED_AT => 'immutable_datetime',
        ];
    }
}
