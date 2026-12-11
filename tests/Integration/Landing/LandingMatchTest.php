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

use Illuminate\Support\Facades\Mail;
use Simplysmart\Board\Enums\TicketPriority;
use Simplysmart\Board\Landing\LandingRoutes;
use Simplysmart\Board\Landing\MatchResult;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Tests\Integration\BoardTestCase;

/**
 * Formularz dopasowania z landingu: zgłoszenie trafia do bazy jako zgłoszenie board (bez maila) w kolejce landingu,
 * z wynikiem oceny i odpowiedziami, wynik wraca na landing, „najtaniej i bez planowania” nie pasuje, budżet poniżej
 * progu, walidacja i pułapka na boty, powrót na landing na stronie głównej domeny.
 */
class LandingMatchTest extends BoardTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
    }

    public function test_a_planned_request_with_a_package_fits_and_opens_a_ticket_in_the_landing_queue(): void
    {
        $queue = new TicketQueue();
        $queue->forceFill(['organization_id' => $this->organization->id, 'name' => 'Strona', 'source' => 'landing', 'sla_clock' => 'calendar'])->save();

        $this->post(route('board.landing.match'), $this->answers())
            ->assertRedirect(route('board.home') . '#dopasowanie')
            ->assertSessionHas('landing_match.verdict', MatchResult::FIT)
            ->assertSessionHas('landing_match.priorities', ['tech_debt', 'security', 'training', 'support', 'processes']);

        $ticket = Ticket::query()->sole();
        $this->assertSame($this->organization->id, $ticket->organization_id);
        $this->assertSame($queue->id, $ticket->queue_id);
        $this->assertSame('jan@firma.example', $ticket->requester_email);
        $this->assertStringContainsString('Firma Testowa', $ticket->name);
        $body = TicketMessage::query()->sole()->body;
        $this->assertStringContainsString('ERP, sklep internetowy', $body);
        $this->assertStringContainsString(text('board::landing.match.options.tech_debt.high'), $body);
        $this->assertStringContainsString(text('board::landing.match.options.processes.partial'), $body);
        Mail::assertNothingSent();

        $this->get(route('board.home'))->assertOk()->assertSee('data-lp-open', false)->assertSee(text('board::landing.match.results.fit.badge'));
    }

    public function test_the_cheapest_without_planning_approach_does_not_fit_and_gets_a_low_priority(): void
    {
        $this->post(route('board.landing.match'), $this->answers(['approach' => 'cheap_rush']))
            ->assertSessionHas('landing_match.verdict', MatchResult::NO_FIT);

        $this->assertSame(TicketPriority::Low, Ticket::query()->sole()->priority);
    }

    public function test_the_configured_organization_receives_the_ticket_even_when_there_are_several(): void
    {
        $other = $this->organization('Inna');
        $other->forceFill(['json_attributes' => ['install_key' => 'welcon']])->save();
        config(['board.landing.organization' => 'welcon']);

        $this->post(route('board.landing.match'), $this->answers())->assertSessionHas('landing_match.verdict', MatchResult::FIT);

        $this->assertSame($other->id, Ticket::query()->sole()->organization_id);
    }

    public function test_a_budget_below_the_smallest_package_gets_a_recommendation(): void
    {
        $this->post(route('board.landing.match'), $this->answers(['budget' => 'below']))
            ->assertSessionHas('landing_match.verdict', MatchResult::LOW_BUDGET);
    }

    public function test_invalid_answers_are_rejected_without_a_ticket(): void
    {
        $this->from(route('board.home'))->post(route('board.landing.match'), $this->answers(['email' => 'nie-adres', 'users' => '101', 'processes' => 'sometimes', 'budget' => '7000', 'consent' => null]))
            ->assertSessionHasErrors(['email', 'users', 'processes', 'budget', 'consent']);

        $this->assertSame(0, Ticket::query()->count());
    }

    public function test_a_filled_trap_is_ignored_without_a_ticket(): void
    {
        $this->post(route('board.landing.match'), $this->answers(['website' => 'https://spam.example']))
            ->assertRedirect(route('board.home') . '#dopasowanie')
            ->assertSessionMissing('landing_match');

        $this->assertSame(0, Ticket::query()->count());
    }

    public function test_with_the_landing_on_the_domain_root_the_form_returns_to_the_root_landing(): void
    {
        config(['board.landing.root' => true]);
        $this->app->make(LandingRoutes::class)->register();
        $this->app->make('router')->getRoutes()->refreshNameLookups();

        $this->post(route('board.landing.match'), $this->answers(['website' => 'https://spam.example']))
            ->assertRedirect(route('board.landing') . '#dopasowanie');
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
