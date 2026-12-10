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

namespace Simplysmart\Board\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Simplysmart\Board\Landing\MatchForm;
use Simplysmart\Board\Landing\MatchResult;

/**
 * Zgłoszenie z formularza dopasowania landingu do zespołu: odpowiedzi (Landing\MatchForm) i wynik oceny
 * (Landing\MatchResult), tekstowo; „Odpowiedz” trafia do zgłaszającego (Reply-To). Wysyłka synchroniczna
 * (Http\Controllers\LandingMatchController).
 */
final class LandingMatchMail extends Mailable
{
    /**
     * @param array<string, mixed> $answers
     */
    public function __construct(
        public readonly array $answers,
        public readonly MatchResult $result,
    ) {}

    public function envelope(): Envelope
    {
        $email = $this->answer(MatchForm::EMAIL);

        return new Envelope(
            replyTo: $email === '' ? [] : [new Address($email, $this->answer(MatchForm::COMPANY))],
            subject: text('board::landing.match.mail_subject', ['company' => $this->answer(MatchForm::COMPANY)]),
        );
    }

    public function content(): Content
    {
        return new Content(text: 'board::mail.text.landing-match', with: ['answer' => $this->answer(...)]);
    }

    /** Odpowiedź tekstowa z pola; brak — pusty tekst. */
    public function answer(string $field): string
    {
        $value = $this->answers[$field] ?? null;

        return is_scalar($value) ? (string) $value : '';
    }
}
