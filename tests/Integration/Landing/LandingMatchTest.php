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

namespace Simplysmart\Board\Tests\Integration\Landing;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Simplysmart\Board\Landing\MatchResult;
use Simplysmart\Board\Mail\LandingMatchMail;
use Simplysmart\Polygon\Tests\Support\ZonePackageTestCase;

/**
 * Formularz dopasowania z landingu: zgłoszenie trafia mailem na adres kontaktu z wynikiem oceny, wynik wraca na
 * landing, „najtaniej i bez planowania” nie pasuje, budżet poniżej progu, walidacja i pułapka na boty.
 */
class LandingMatchTest extends ZonePackageTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['board.landing.contact_email' => 'oferty@example.com']);
        Mail::fake();
    }

    public function test_a_planned_request_with_a_package_fits_and_is_mailed_to_the_team(): void
    {
        $this->post(route('board.landing.match'), $this->answers())
            ->assertRedirect(route('board.home') . '#dopasowanie')
            ->assertSessionHas('landing_match.verdict', MatchResult::FIT);

        Mail::assertSent(LandingMatchMail::class, static fn(LandingMatchMail $mail): bool => $mail->hasTo('oferty@example.com')
            && $mail->hasReplyTo('jan@firma.example')
            && $mail->result->hours === 43
            && $mail->result->priorities === ['tech_debt', 'security', 'training', 'support', 'processes']
            && str_contains($mail->render(), 'ERP, sklep internetowy')
            && str_contains($mail->render(), text('board::landing.match.options.tech_debt.high')));

        $this->get(route('board.home'))->assertOk()->assertSee('data-lp-open', false)->assertSee(text('board::landing.match.results.fit.badge'));
    }

    public function test_the_cheapest_without_planning_approach_does_not_fit(): void
    {
        $this->post(route('board.landing.match'), $this->answers(['approach' => 'cheap_rush']))
            ->assertSessionHas('landing_match.verdict', MatchResult::NO_FIT);
    }

    public function test_a_budget_below_the_smallest_package_gets_a_recommendation(): void
    {
        $this->post(route('board.landing.match'), $this->answers(['budget' => 'below']))
            ->assertSessionHas('landing_match.verdict', MatchResult::LOW_BUDGET);
    }

    public function test_invalid_answers_are_rejected_without_a_mail(): void
    {
        $this->from(route('board.home'))->post(route('board.landing.match'), $this->answers(['email' => 'nie-adres', 'users' => '101', 'processes' => 'sometimes', 'budget' => '7000', 'consent' => null]))
            ->assertSessionHasErrors(['email', 'users', 'processes', 'budget', 'consent']);

        Mail::assertNothingSent();
    }

    public function test_a_filled_trap_is_ignored_without_a_mail(): void
    {
        $this->post(route('board.landing.match'), $this->answers(['website' => 'https://spam.example']))
            ->assertRedirect(route('board.home') . '#dopasowanie')
            ->assertSessionMissing('landing_match');

        Mail::assertNothingSent();
    }

    /**
     * @param array<string, string|null> $overrides
     * @return array<string, string|null>
     */
    private function answers(array $overrides = []): array
    {
        return [
            'company' => 'Firma Testowa',
            'email' => 'jan@firma.example',
            'phone' => '',
            'industry' => 'Logistyka',
            'systems' => 'ERP, sklep internetowy',
            'users' => '25',
            'processes' => 'partial',
            'training' => 'partial',
            'tech_debt' => 'high',
            'it_department' => 'external',
            'security' => 'basic',
            'budget' => '10000',
            'data_protection' => 'Kopie co noc',
            'approach' => 'planned',
            'consent' => '1',
            ...$overrides,
        ];
    }
}
