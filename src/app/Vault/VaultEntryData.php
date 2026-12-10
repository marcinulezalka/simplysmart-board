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

namespace Simplysmart\Board\Vault;

use Simplysmart\Board\Enums\VaultAccessLevel;
use Simplysmart\Board\Enums\VaultEntryKind;

/**
 * Dane wpisu sejfu (Http\Requests\VaultEntryRequest → Vault\SaveVaultEntry): sekret jawny (null przy zmianie — bez
 * zmiany), dostępy osób jako id konta => poziom.
 */
final readonly class VaultEntryData
{
    /**
     * @param array<int, VaultAccessLevel> $grants
     */
    public function __construct(
        public string $name,
        public int $projectId,
        public VaultEntryKind $kind,
        #[\SensitiveParameter]
        public ?string $secret,
        public ?string $login = null,
        public ?string $url = null,
        public ?string $notes = null,
        public array $grants = [],
    ) {}
}
