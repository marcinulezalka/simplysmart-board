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
use Simplysmart\Board\Landing\LandingContent;
use Simplysmart\Board\Landing\LandingOffer;
use Simplysmart\Board\Providers\BoardServiceProvider;
use Simplysmart\Board\Providers\ClientPortalServiceProvider;
use Simplysmart\Polygon\Queries\Legal\LegalDocumentVersions;
use Simplysmart\Polygon\Zones\ZoneRedirects;

/**
 * Wejście do strefy (`/board` albo `/` przy pustym BOARD_SLUG — strona główna wdrożenia): gość widzi landing sprzedażowy
 * (problemy, usługi, współpraca, cennik tokenów z Landing\LandingOffer, FAQ) z wejściem do portalu klienta (strefa
 * `board_client`), kontaktem sprzedaży (mailto: na `board.landing.contact_email`, pusty — MAIL_FROM_ADDRESS), dyskretnym
 * logowaniem zespołu i opublikowanymi dokumentami prawnymi polygonu; zalogowany członek zespołu — jak dotąd jego strona
 * startowa (Zones\ZoneRedirects::entry()). Nazwa firmy z APP_NAME, opis z `BOARD_LANDING_TAGLINE`.
 */
final readonly class LandingController
{
    public function __construct(
        private AuthFactory $auth,
        private ZoneRedirects $redirects,
        private LegalDocumentVersions $legal,
        private Repository $config,
        private LandingOffer $offer,
    ) {}

    public function __invoke(): View|RedirectResponse
    {
        if ($this->auth->guard(BoardServiceProvider::ZONE)->check()) {
            return redirect()->to($this->redirects->entry());
        }

        $tagline = $this->config->string('board.landing.tagline', '');

        return view('board::landing', [
            'tagline' => $tagline !== '' ? $tagline : text('board::landing.hero.lead', ['name' => $this->config->string('app.name', '')]),
            'portalRoute' => ClientPortalServiceProvider::ZONE . '.home',
            'teamRoute' => BoardServiceProvider::ZONE . '.auth.login',
            'legalDocuments' => $this->legal->publishedTypes(),
            'demoUrl' => $this->mailto(text('board::landing.contact.demo_subject')),
            'orderUrl' => fn(string $plan): string => $this->mailto(text('board::landing.contact.order_subject', ['plan' => text('board::landing.plans.' . $plan . '.name')])),
            'offer' => $this->offer,
            'nav' => LandingContent::NAV,
            'problems' => LandingContent::PROBLEMS,
            'services' => LandingContent::SERVICES,
            'steps' => LandingContent::STEPS,
            'faq' => LandingContent::FAQ,
        ]);
    }

    /** Odnośnik mailto: do kontaktu sprzedaży z tematem wiadomości. */
    private function mailto(string $subject): string
    {
        $email = $this->config->get('board.landing.contact_email');

        if (! is_string($email) || $email === '') {
            $email = $this->config->get('mail.from.address');
        }

        return 'mailto:' . (is_string($email) ? $email : '') . '?subject=' . rawurlencode($subject);
    }
}
