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

use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Simplysmart\Board\Enums\VaultAction;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\VaultEntry;
use Simplysmart\Board\Models\VaultLink;
use Simplysmart\Polygon\Security\HmacKey;

/**
 * Linki czasowe sejfu (reguła etapu 5): link wygasa przy pierwszym otwarciu albo po terminie (najwyżej
 * `MAX_HOURS`), w bazie zostaje tylko skrót HMAC tokenu (`POLYGON_HMAC_KEY`), a utworzenie, otwarcie i każda próba
 * po wygaśnięciu trafiają do dziennika.
 */
final readonly class VaultLinks
{
    public const int MAX_HOURS = 24;

    private const int TOKEN_LENGTH = 48;

    public function __construct(
        private HmacKey $key,
        private VaultCipher $cipher,
        private VaultLog $log,
    ) {}

    /**
     * @return string Token linku — pokazywany raz, nie da się go odtworzyć z bazy.
     */
    public function create(VaultEntry $entry, BoardAccount $author, int $hours, ?CarbonImmutable $at = null): string
    {
        $token = Str::random(self::TOKEN_LENGTH);
        $link = new VaultLink();
        $link->forceFill([
            VaultEntry::FOREIGN_KEY => $entry->id,
            VaultLink::ACCOUNT_ID => $author->getKey(),
            VaultLink::TOKEN_HASH => $this->hash($token),
            VaultLink::EXPIRES_AT => ($at ?? CarbonImmutable::now())->addHours(max(1, min(self::MAX_HOURS, $hours))),
        ])->save();
        $this->log->record($entry, VaultAction::LinkCreated, $author);

        return $token;
    }

    /**
     * Otwiera link: sekret przy pierwszym otwarciu w terminie, null — link wygasły albo użyty (zapisany w dzienniku);
     * nieznany token — false.
     *
     * @return array{0: VaultEntry, 1: string|null}|false
     */
    public function open(string $token, ?CarbonImmutable $at = null): array|false
    {
        $at ??= CarbonImmutable::now();
        $link = VaultLink::query()->where(VaultLink::TOKEN_HASH, $this->hash($token))->with('entry')->first();

        if ($link === null) {
            return false;
        }

        if (! $link->isUsable($at)) {
            $this->log->record($link->entry, VaultAction::LinkExpired, null);

            return [$link->entry, null];
        }

        $link->forceFill([VaultLink::USED_AT => $at])->save();
        $this->log->record($link->entry, VaultAction::LinkOpened, null);

        return [$link->entry, $this->cipher->decrypt($link->entry->secret)];
    }

    private function hash(string $token): string
    {
        return hash_hmac('sha256', $token, $this->key->value);
    }
}
