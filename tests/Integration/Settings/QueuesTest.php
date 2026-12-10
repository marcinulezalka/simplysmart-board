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

namespace Simplysmart\Board\Tests\Integration\Settings;

use Simplysmart\Board\Enums\SlaClock;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Tests\Integration\BoardTestCase;

/**
 * Kolejki zgłoszeń w ustawieniach (C12): tylko z `settings.manage`, czasy SLA w godzinach zapisane w minutach,
 * zegar domyślny z konfiguracji.
 */
class QueuesTest extends BoardTestCase
{
    public function test_the_owner_adds_and_changes_a_queue(): void
    {
        config(['board.sla.default_clock' => 'calendar']);
        $this->signInWithRole('owner');

        $this->get(route('board.settings.queues.create'))->assertOk()->assertSee('value="calendar" selected', false);
        $this->post(route('board.settings.queues.store'), ['name' => 'Wsparcie', 'source' => 'manual', 'sla_clock' => 'business', 'sla_response_hours' => '4', 'sla_resolve_hours' => '16', 'is_active' => '1'])
            ->assertRedirect(route('board.settings.index'));

        $queue = TicketQueue::query()->sole();
        $this->assertSame([240, 960, SlaClock::Business], [$queue->sla_response_minutes, $queue->sla_resolve_minutes, $queue->sla_clock]);

        $this->put(route('board.settings.queues.update', $queue->token), ['name' => 'Wsparcie 24/7', 'source' => 'email', 'sla_clock' => 'calendar', 'sla_resolve_hours' => '', 'is_active' => '0'])->assertRedirect();
        $queue->refresh();
        $this->assertSame(['Wsparcie 24/7', null, false], [$queue->name, $queue->sla_resolve_minutes, $queue->is_active]);
        $this->get(route('board.settings.index'))->assertOk()->assertSee('Wsparcie 24/7');
    }

    public function test_sla_hours_are_limited(): void
    {
        $this->signInWithRole('owner');

        $this->post(route('board.settings.queues.store'), ['name' => 'X', 'source' => 'manual', 'sla_clock' => 'business', 'sla_resolve_hours' => (string) (TicketQueue::SLA_MAX_HOURS + 1)])
            ->assertSessionHasErrors('sla_resolve_hours');
    }

    public function test_a_manager_cannot_change_settings(): void
    {
        $this->signInWithRole('manager');

        $this->get(route('board.settings.index'))->assertForbidden();
        $this->post(route('board.settings.queues.store'), ['name' => 'X'])->assertForbidden();
    }
}
