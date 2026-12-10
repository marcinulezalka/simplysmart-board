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

use Simplysmart\Board\Enums\VaultAction;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\VaultEntry;
use Simplysmart\Polygon\Auth\SignIn\PinCheckResult;
use Simplysmart\Polygon\Auth\SignIn\PinVerifier;

/**
 * Odsłonięcie sekretu po PIN-ie konta (decyzja D2: PIN konta przez PinVerifier polygonu — limit prób, blokada konta
 * i maile o blokadzie są już tam). Każda próba trafia do dziennika: odsłonięcie albo błędny PIN.
 */
final readonly class VaultReveal
{
    public function __construct(
        private PinVerifier $pins,
        private VaultCipher $cipher,
        private VaultLog $log,
    ) {}

    /**
     * @return array{0: PinCheckResult, 1: string|null} Wynik sprawdzenia PIN-u i sekret (tylko przy poprawnym PIN-ie).
     *
     * @throws VaultKeyMissing
     */
    public function reveal(VaultEntry $entry, BoardAccount $account, #[\SensitiveParameter] string $pin, ?string $ip): array
    {
        $result = $this->pins->verify($account, $pin, $ip);

        if ($result !== PinCheckResult::Valid) {
            $this->log->record($entry, VaultAction::PinFailed, $account);

            return [$result, null];
        }

        $secret = $this->cipher->decrypt($entry->secret);
        $this->log->record($entry, VaultAction::Reveal, $account);

        return [$result, $secret];
    }
}
