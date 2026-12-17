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

/**
 * Assety paczki budowane Vite paczki (`vite.config.js`, orkiestrator polygonu) do `public/build/`, wstawiane
 * w widokach przez `@packageAssets('board', BoardAssets::ENTRIES)`.
 */
final class BoardAssets
{
    /** Katalog `public/` paczki z buildem (Assets\PackageAssets polygonu, `public/vendor/board/`). */
    public const string PUBLIC_PATH = __DIR__ . '/../../public';

    /** @var list<string> Komponenty ModernGrad, tokeny trybów kolorystycznych w kolejności nadpisywania i zachowanie strefy. */
    public const array ENTRIES = [
        'resources/scss/app.scss',
        'resources/scss/board/theme.scss',
        'resources/scss/board/wcag/theme.scss',
        'resources/scss/board/wcag-contrast/theme.scss',
        'resources/js/board.js',
    ];

    /** @var list<string> Landing na wejściu do strefy: własny ciemny motyw i zachowanie (fazy, schemat, kalkulator, formularz). */
    public const array LANDING = [
        'resources/scss/landing.scss',
        'resources/js/landing.js',
    ];
}
