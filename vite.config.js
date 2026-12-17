/**
 * This file is part of simplysmart/board.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

/**
 * Assety paczki board budowane orkiestratorem polygonu (`npm run build` / `npm run dev` w projekcie,
 * vendor/simplysmart/polygon/bin/assets.mjs) do src/public/build/ (commitowany; `root: 'src'`). Zwykły obiekt
 * konfiguracji Vite, bez importu `vite` — zależności są w projekcie. Wejścia: Support\BoardAssets (komponenty ModernGrad,
 * potem tokeny trybów: jasny/ciemny, WCAG, WCAG duży kontrast; osobno landing — BoardAssets::LANDING).
 */
export default {
    root: 'src',
    publicDir: false,
    build: {
        rollupOptions: {
            input: [
                'resources/scss/app.scss',
                'resources/scss/board/theme.scss',
                'resources/scss/board/wcag/theme.scss',
                'resources/scss/board/wcag-contrast/theme.scss',
                'resources/js/board.js',
                'resources/scss/landing.scss',
                'resources/js/landing.js',
            ],
        },
    },
};
