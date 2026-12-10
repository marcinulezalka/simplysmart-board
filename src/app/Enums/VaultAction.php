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

namespace Simplysmart\Board\Enums;

/**
 * Zdarzenie dziennika dostępu sejfu (kolumna `action` tabeli `board_vault_access_log`). Etykiety:
 * `board::enums.vault_action.*`.
 */
enum VaultAction: string
{
    case Reveal = 'reveal';
    case Copy = 'copy';
    case PinFailed = 'pin_failed';
    case LinkCreated = 'link_created';
    case LinkOpened = 'link_opened';
    case LinkExpired = 'link_expired';
    case Updated = 'updated';

    public function label(): string
    {
        return text('board::enums.vault_action.' . $this->value);
    }

    /**
     * Ton plakietki zdarzenia (klasa `bd-badge--<ton>`).
     */
    public function tone(): string
    {
        return match ($this) {
            self::PinFailed, self::LinkExpired => 'danger',
            self::Reveal, self::Copy, self::LinkOpened => 'warning',
            self::LinkCreated, self::Updated => 'neutral',
        };
    }
}
