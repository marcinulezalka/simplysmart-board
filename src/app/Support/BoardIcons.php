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

namespace Simplysmart\Board\Support;

use Simplysmart\Board\Enums\Icon;
use Simplysmart\Board\Providers\BoardServiceProvider;
use Simplysmart\Polygon\Icons\IconifyCollection;

/**
 * Ikony interfejsu strefy `board` składane na serwerze jako SVG (Icons\IconifyCollection polygonu) z lokalnego wycinka
 * `resources/icons/fluent.json` — bez web componentu i bez zapytań do API Iconify. Zestaw wczytuje się raz na proces.
 */
final class BoardIcons
{
    public const string PATH = BoardServiceProvider::ROOT . '/resources/icons/' . Icon::SET . '.json';

    private static ?IconifyCollection $collection = null;

    /**
     * Ozdobne SVG ikony (`aria-hidden`) w kolorze tekstu; nazwę czynności niesie etykieta elementu.
     */
    public static function svg(Icon $icon, string $class = 'bd-icon'): string
    {
        return self::collection()->svg($icon->value, ['class' => $class, 'aria-hidden' => 'true', 'focusable' => 'false']) ?? '';
    }

    public static function collection(): IconifyCollection
    {
        return self::$collection ??= IconifyCollection::load(self::PATH);
    }
}
