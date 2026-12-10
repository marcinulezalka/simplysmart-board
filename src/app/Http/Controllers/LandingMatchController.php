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
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Http\RedirectResponse;
use Simplysmart\Board\Http\Requests\LandingMatchRequest;
use Simplysmart\Board\Landing\MatchAssessment;
use Simplysmart\Board\Landing\MatchForm;
use Simplysmart\Board\Mail\LandingMatchMail;
use Simplysmart\Board\Providers\BoardServiceProvider;

/**
 * Formularz dopasowania z landingu: ocena (Landing\MatchAssessment), jeden mail ze zgłoszeniem i wynikiem
 * (Mail\LandingMatchMail) na adres kontaktu landingu (`board.landing.contact_email`, pusty — MAIL_FROM_ADDRESS)
 * i powrót do sekcji formularza z wynikiem w sesji (`landing_match`). Wypełniona pułapka — powrót bez maila i wyniku.
 */
final readonly class LandingMatchController
{
    /** Klucz wyniku w sesji (flash) czytany przez widok landingu. */
    public const string SESSION_KEY = 'landing_match';

    public const string ANCHOR = 'dopasowanie';

    public function __construct(
        private MatchAssessment $assessment,
        private Mailer $mailer,
        private Repository $config,
    ) {}

    public function __invoke(LandingMatchRequest $request): RedirectResponse
    {
        $back = redirect()->to(route(BoardServiceProvider::ZONE . '.home') . '#' . self::ANCHOR);

        if ($request->isTrapped()) {
            return $back;
        }

        /** @var array<string, mixed> $answers */
        $answers = $request->safe()->except([MatchForm::CONSENT, MatchForm::TRAP]);
        $result = $this->assessment->assess($answers);

        $this->mailer->to($this->contactEmail())->send(new LandingMatchMail($answers, $result));

        return $back->with(self::SESSION_KEY, $result->toArray());
    }

    private function contactEmail(): string
    {
        foreach (['board.landing.contact_email', 'mail.from.address'] as $key) {
            $email = $this->config->get($key);

            if (is_string($email) && $email !== '') {
                return $email;
            }
        }

        return '';
    }
}
