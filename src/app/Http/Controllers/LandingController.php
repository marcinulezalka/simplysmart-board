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

namespace Simplysmart\Board\Http\Controllers;

use Illuminate\Config\Repository;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Simplysmart\Board\Providers\BoardServiceProvider;
use Simplysmart\Board\Providers\ClientPortalServiceProvider;
use Simplysmart\Polygon\Queries\Legal\LegalDocumentVersions;
use Simplysmart\Polygon\Zones\ZoneRedirects;

/**
 * Wejście do strefy (`/board` albo `/` przy pustym BOARD_SLUG — strona główna wdrożenia): gość widzi landing firmy
 * z wejściem do portalu klienta (strefa `board_client`), dyskretnym logowaniem zespołu i opublikowanymi dokumentami
 * prawnymi polygonu; zalogowany członek zespołu — jak dotąd jego strona startowa (Zones\ZoneRedirects::entry()).
 * Nazwa firmy z APP_NAME, opis z `BOARD_LANDING_TAGLINE` (pusty — tekst `board::landing.tagline`).
 */
final readonly class LandingController
{
    public function __construct(
        private AuthFactory $auth,
        private ZoneRedirects $redirects,
        private LegalDocumentVersions $legal,
        private Repository $config,
    ) {}

    public function __invoke(): View|RedirectResponse
    {
        if ($this->auth->guard(BoardServiceProvider::ZONE)->check()) {
            return redirect()->to($this->redirects->entry());
        }

        $tagline = $this->config->string('board.landing.tagline', '');

        return view('board::landing', [
            'tagline' => $tagline !== '' ? $tagline : text('board::landing.tagline'),
            'portalRoute' => ClientPortalServiceProvider::ZONE . '.home',
            'teamRoute' => BoardServiceProvider::ZONE . '.auth.login',
            'legalDocuments' => $this->legal->publishedTypes(),
        ]);
    }
}
