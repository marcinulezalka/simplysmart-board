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

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Simplysmart\Board\Enums\VaultAction;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\VaultAccess;
use Simplysmart\Board\Models\VaultEntry;

/**
 * Dopisuje zdarzenie do dziennika dostępu sejfu: wpis, konto (null — link czasowy), zdarzenie, IP i przeglądarka
 * żądania.
 */
final readonly class VaultLog
{
    private const int USER_AGENT_LENGTH = 500;

    public function __construct(
        private Request $request,
    ) {}

    public function record(VaultEntry $entry, VaultAction $action, ?BoardAccount $account): VaultAccess
    {
        $access = new VaultAccess();
        $access->forceFill([
            VaultEntry::FOREIGN_KEY => $entry->id,
            VaultAccess::ACCOUNT_ID => $account?->getKey(),
            VaultAccess::ACTION => $action,
            VaultAccess::IP => $this->request->ip(),
            VaultAccess::USER_AGENT => Str::limit((string) $this->request->userAgent(), self::USER_AGENT_LENGTH, ''),
        ])->save();

        return $access;
    }
}
