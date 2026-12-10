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
 * Stan projektu (kolumna `status` tabeli `board_projects`, w miejsce stanu wiersza polygonu): szkic z „Zapisz szkic”,
 * w toku, wstrzymany, zakończony. Etykiety: `board::enums.project_status.*`.
 */
enum ProjectStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case OnHold = 'on_hold';
    case Completed = 'completed';

    /** Parametr filtra listy projektów. */
    public const string PARAMETER = 'status';

    public function label(): string
    {
        return text('board::enums.project_status.' . $this->value);
    }

    /**
     * Ton plakietki stanu (klasa `bd-badge--<ton>`).
     */
    public function tone(): string
    {
        return match ($this) {
            self::Draft => 'neutral',
            self::Active => 'brand',
            self::OnHold => 'warning',
            self::Completed => 'success',
        };
    }
}
