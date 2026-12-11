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

use Illuminate\Http\RedirectResponse;
use Simplysmart\Board\Http\Requests\LandingMatchRequest;
use Simplysmart\Board\Landing\LandingRoutes;
use Simplysmart\Board\Landing\LandingTickets;
use Simplysmart\Board\Landing\MatchAssessment;
use Simplysmart\Board\Landing\MatchForm;

/**
 * Formularz dopasowania z landingu: ocena (Landing\MatchAssessment), zgłoszenie z odpowiedziami i wynikiem
 * zapisane w bazie (Landing\LandingTickets — zespół odpowiada z wątku zgłoszenia) i powrót do sekcji formularza na landingu
 * (Landing\LandingRoutes)
 * z wynikiem w sesji (`landing_match`). Wypełniona pułapka — powrót bez zgłoszenia i wyniku.
 */
final readonly class LandingMatchController
{
    /** Klucz wyniku w sesji (flash) czytany przez widok landingu. */
    public const string SESSION_KEY = 'landing_match';

    public const string ANCHOR = 'dopasowanie';

    public function __construct(
        private MatchAssessment $assessment,
        private LandingTickets $tickets,
        private LandingRoutes $routes,
    ) {}

    public function __invoke(LandingMatchRequest $request): RedirectResponse
    {
        $back = redirect()->to(route($this->routes->routeName()) . '#' . self::ANCHOR);

        if ($request->isTrapped()) {
            return $back;
        }

        /** @var array<string, mixed> $answers */
        $answers = $request->safe()->except([MatchForm::CONSENT, MatchForm::TRAP]);
        $result = $this->assessment->assess($answers);

        $this->tickets->open($answers, $result);

        return $back->with(self::SESSION_KEY, $result->toArray());
    }

}
