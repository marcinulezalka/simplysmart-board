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
 * Kolor akcentu motywu ModernGrad strefy (`board.theme.accent`, BOARD_THEME_ACCENT): atrybut `data-accent` na <html>,
 * który przełącza tokeny marki `--bd-*` (board/theme.scss i tryby WCAG). Domyślnie fiolet; nieznana wartość — fiolet.
 */
enum ThemeAccent: string
{
    case Violet = 'violet';
    case Green = 'green';

    /** Akcent z konfiguracji wdrożenia. */
    public static function configured(): self
    {
        $value = config('board.theme.accent');

        return is_string($value) ? self::tryFrom(strtolower(trim($value))) ?? self::Violet : self::Violet;
    }
}
