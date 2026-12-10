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

use Illuminate\Database\Eloquent\Relations\HasMany;
use Simplysmart\Board\Enums\VaultEntryKind;
use Simplysmart\Board\Models\Relations\BelongsToProject;
use Simplysmart\Polygon\Models\DataModel;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Models\Relations\BelongsToOrganization;

/**
 * Wpis sejfu (`board_vault_entries`): projekt, rodzaj, login, adres, notatki i sekret zaszyfrowany kluczem sejfu
 * `BOARD_VAULT_KEY` (Vault\VaultCipher — nie APP_KEY, więc zrzut bazy bez klucza nic nie odsłania). `secret` jest
 * ukryty w serializacji; odsłania go tylko Vault\VaultReveal po PIN-ie, z wpisem w dzienniku.
 *
 * @property int $organization_id
 * @property int $project_id
 * @property VaultEntryKind $kind
 * @property string|null $login
 * @property string $secret
 * @property string|null $url
 * @property string|null $notes
 * @property-read Project|null $project
 * @property-read \Illuminate\Database\Eloquent\Collection<int, VaultGrant> $grants
 */
final class VaultEntry extends DataModel
{
    use BelongsToOrganization;
    use BelongsToProject;

    public const string TABLE = 'board_vault_entries';

    public const string FOREIGN_KEY = 'entry_id';

    public const string KIND = 'kind';

    public const string LOGIN = 'login';

    public const string SECRET = 'secret';

    public const string URL = 'url';

    public const string NOTES = 'notes';

    protected $table = self::TABLE;

    /**
     * @var list<string>
     */
    protected $hidden = [self::SECRET];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true, self::KIND => 'other'];

    /**
     * @return HasMany<VaultGrant, $this>
     */
    public function grants(): HasMany
    {
        return $this->hasMany(VaultGrant::class, self::FOREIGN_KEY);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Organization::FOREIGN_KEY => 'integer',
            Project::FOREIGN_KEY => 'integer',
            self::KIND => VaultEntryKind::class,
            self::LOGIN => 'string',
            self::SECRET => 'string',
            self::URL => 'string',
            self::NOTES => 'string',
        ];
    }
}
