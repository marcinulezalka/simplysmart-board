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
use LogicException;
use Simplysmart\Board\Enums\VaultAction;
use Simplysmart\Board\Models\Relations\BelongsToAccount;

/**
 * Wpis dziennika dostępu sejfu (`board_vault_access_log`): wpis sejfu, konto (null — otwarcie linku czasowego),
 * zdarzenie, adres IP i przeglądarka. Tylko dopisywanie — zmiana i usunięcie rzucają wyjątek.
 *
 * @property int $id
 * @property int $entry_id
 * @property int|null $account_id
 * @property VaultAction $action
 * @property string|null $ip
 * @property string|null $user_agent
 * @property \Carbon\CarbonImmutable $created_at
 */
final class VaultAccess extends Model
{
    use BelongsToAccount;

    public const string TABLE = 'board_vault_access_log';

    public const string ACCOUNT_ID = 'account_id';

    public const string ACTION = 'action';

    public const string IP = 'ip';

    public const string USER_AGENT = 'user_agent';

    public const null UPDATED_AT = null;

    protected $table = self::TABLE;

    protected static function booted(): void
    {
        static::updating(static fn(): never => throw new LogicException('Dziennik sejfu jest tylko do dopisywania.'));
        static::deleting(static fn(): never => throw new LogicException('Dziennik sejfu jest tylko do dopisywania.'));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            VaultEntry::FOREIGN_KEY => 'integer',
            self::ACCOUNT_ID => 'integer',
            self::ACTION => VaultAction::class,
            self::IP => 'string',
            self::USER_AGENT => 'string',
            'created_at' => 'immutable_datetime',
        ];
    }
}
