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
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Simplysmart\Board\Landing\LandingContent;
use Simplysmart\Board\Landing\LandingRoutes;
use Simplysmart\Board\Landing\MatchForm;
use Simplysmart\Board\Landing\RbhPricing;
use Simplysmart\Board\Providers\BoardServiceProvider;
use Simplysmart\Board\Providers\ClientPortalServiceProvider;
use Simplysmart\Polygon\Enums\LegalDocumentType;
use Simplysmart\Polygon\Queries\Legal\LegalDocumentVersions;
use Simplysmart\Polygon\Zones\ZoneRedirects;

/**
 * Wejście do strefy (`/board` albo `/` przy pustym BOARD_SLUG — strona główna wdrożenia): gość widzi landing welcon
 * (hero z kapsułą faz, schemat przepływu, dług technologiczny i bezpieczeństwo, kalkulator RBH z Landing\RbhPricing,
 * partnerzy, formularz dopasowania — Http\Controllers\LandingMatchController) z wejściem do portalu klienta (strefa
 * `board_client`), dyskretnym logowaniem zespołu i opublikowanymi dokumentami prawnymi polygonu; zalogowany członek
 * zespołu — jak dotąd jego strona startowa (Zones\ZoneRedirects::entry()). Opis pod nagłówkiem z `BOARD_LANDING_TAGLINE`.
 * Przy landingu na stronie głównej domeny (Landing\LandingRoutes::atRoot()) wejście do strefy (`board.home`) prowadzi
 * gościa na logowanie zespołu, a landing jest pod `board.landing`.
 */
final readonly class LandingController
{
    public function __construct(
        private AuthFactory $auth,
        private ZoneRedirects $redirects,
        private LegalDocumentVersions $legal,
        private Repository $config,
        private RbhPricing $pricing,
        private LandingRoutes $routes,
    ) {}

    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($this->auth->guard(BoardServiceProvider::ZONE)->check() || ! $request->routeIs($this->routes->routeName())) {
            return redirect()->to($this->redirects->entry());
        }

        $tagline = $this->config->string('board.landing.tagline', '');
        $packages = $this->pricing->packages();
        $result = $request->session()->get(LandingMatchController::SESSION_KEY);
        $legalDocuments = $this->legal->publishedTypes();
        $amount = static fn(int $value): string => text('board::landing.amount', ['amount' => local_number($value)]);
        $tiers = LandingContent::PACKAGE_TIERS;
        $tierKey = static fn(int $tier): string => $tiers[min($tier, count($tiers) - 1)];
        $steps = [];

        foreach ($this->pricing->calculatorSteps() as $budget => $step) {
            $steps[$budget] = [
                'budget' => $amount($budget),
                'rate' => $amount($step['rate']),
                'hours' => text('board::landing.calculator.hours_value', ['hours' => local_number($step['hours'])]),
                'scope' => text('board::landing.packages.' . $tierKey($step['tier']) . '.scope'),
            ];
        }

        $packageCards = [];

        foreach ($packages as $index => $budget) {
            $packageCards[] = [
                'tier' => $tierKey($index),
                'number' => sprintf('%02d', $index + 1),
                'budget' => $budget,
                'rate' => $this->pricing->rateFor($budget),
                'hours' => $this->pricing->hoursFor($budget),
                'featured' => $index === LandingContent::FEATURED_TIER,
                'lowest' => $this->pricing->rateFor($budget) === $this->pricing->rateMin(),
            ];
        }

        return view('board::landing', [
            'tagline' => $tagline,
            'portalRoute' => ClientPortalServiceProvider::ZONE . '.home',
            'teamRoute' => BoardServiceProvider::ZONE . '.auth.login',
            'matchRoute' => BoardServiceProvider::ZONE . '.landing.match',
            'matchAnchor' => LandingMatchController::ANCHOR,
            'legalDocuments' => $legalDocuments,
            'privacyPublished' => in_array(LegalDocumentType::Privacy, $legalDocuments, true),
            'cookiesPublished' => in_array(LegalDocumentType::Cookies, $legalDocuments, true),
            'pricing' => $this->pricing,
            'packages' => $packages,
            'packagesText' => Arr::join(array_map($amount, $packages), ', ', text('board::landing.list_last')),
            'packagesShort' => implode(' / ', array_map(static fn(int $budget): string => intdiv($budget, 1000) . 'k', $packages)),
            'amount' => $amount,
            'calculatorSteps' => $steps,
            'packageCards' => $packageCards,
            'cooperationUrl' => LandingContent::COOPERATION_URL,
            'calculatorStart' => $packages[intdiv(count($packages), 2)] ?? 0,
            'matchResult' => is_array($result) ? $result : null,
            'matchOpen' => is_array($result) || $request->session()->has('errors'),
            'form' => MatchForm::class,
            'nav' => LandingContent::NAV,
            'phases' => LandingContent::PHASES,
            'metrics' => LandingContent::METRICS,
            'flow' => LandingContent::FLOW,
            'cyber' => LandingContent::CYBER,
            'partners' => LandingContent::PARTNERS,
        ]);
    }
}
