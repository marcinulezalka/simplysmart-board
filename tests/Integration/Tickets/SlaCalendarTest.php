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

namespace Simplysmart\Board\Tests\Integration\Tickets;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Simplysmart\Board\Enums\SlaClock;
use Simplysmart\Board\Enums\TicketStatus;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Tickets\SlaCalendar;
use Simplysmart\Board\Tickets\SlaStatus;
use Simplysmart\Polygon\Enums\HolidaySource;
use Simplysmart\Polygon\Models\Dictionaries\Country;
use Simplysmart\Polygon\Models\Dictionaries\Holiday;
use Tests\TestCase;

/**
 * Termin SLA (reguła etapu 3): godziny kalendarzowe biegną całą dobę, godziny pracy tylko w oknie `board.work_hours`
 * w dni robocze strefy aplikacji, z pominięciem dni wolnych kraju aplikacji; stan plakietki SLA.
 */
class SlaCalendarTest extends TestCase
{
    use RefreshDatabase;

    private const string ZONE = 'Europe/Warsaw';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.timezone' => self::ZONE,
            'app.country' => 'PL',
            'board.work_hours.start' => '08:00',
            'board.work_hours.end' => '16:00',
            'board.work_hours.days' => '1,2,3,4,5',
        ]);
    }

    public function test_calendar_hours_run_around_the_clock(): void
    {
        $this->assertDue('2026-12-11 17:00', '2026-12-11 15:00', 120, SlaClock::Calendar);
    }

    public function test_business_hours_continue_after_the_weekend(): void
    {
        $this->assertDue('2026-12-14 09:00', '2026-12-11 15:00', 120, SlaClock::Business);
    }

    public function test_business_hours_start_counting_at_opening_time(): void
    {
        $this->assertDue('2026-12-09 09:00', '2026-12-09 06:00', 60, SlaClock::Business);
        $this->assertDue('2026-12-10 09:00', '2026-12-09 18:30', 60, SlaClock::Business);
    }

    public function test_business_hours_skip_the_days_off_of_the_application_country(): void
    {
        $poland = (new Country())->forceFill(['name' => 'Polska', 'alpha_code_2' => 'PL', 'is_active' => true]);
        $poland->save();

        foreach (['2026-12-24', '2026-12-25'] as $date) {
            (new Holiday())->forceFill(['name' => 'Święto ' . $date, 'country_id' => $poland->id, 'holiday_date' => $date, 'source' => HolidaySource::Manual])->save();
        }

        $this->assertDue('2026-12-28 08:30', '2026-12-23 15:30', 60, SlaClock::Business);
    }

    public function test_invalid_work_hours_fall_back_to_the_defaults(): void
    {
        config(['board.work_hours.start' => '25:00', 'board.work_hours.days' => 'x']);

        $this->assertDue('2026-12-14 09:00', '2026-12-11 15:00', 120, SlaClock::Business);
    }

    public function test_the_sla_badge_shows_time_left_warning_and_overdue(): void
    {
        $now = CarbonImmutable::parse('2026-12-10 10:00', self::ZONE);
        $ticket = new Ticket();
        $ticket->forceFill([Ticket::SLA_DUE_AT => $now->addDays(2)->addHours(3)]);

        $left = SlaStatus::of($ticket, $now);
        $this->assertSame(['neutral', 'zostało 2 d 3 h'], [$left?->tone, $left?->label]);

        $ticket->sla_due_at = $now->addHours(3)->addMinutes(20);
        $this->assertSame('warning', SlaStatus::of($ticket, $now)?->tone);

        $ticket->sla_due_at = $now->subMinutes(45);
        $overdue = SlaStatus::of($ticket, $now);
        $this->assertSame(['danger', 'po terminie 45 min', true], [$overdue?->tone, $overdue?->label, $overdue?->overdue]);

        $ticket->status = TicketStatus::Resolved;
        $this->assertNull(SlaStatus::of($ticket, $now));
    }

    private function assertDue(string $expected, string $start, int $minutes, SlaClock $clock): void
    {
        $due = app(SlaCalendar::class)->dueAt(CarbonImmutable::parse($start, self::ZONE), $minutes, $clock);

        $this->assertSame($expected, $due->setTimezone(self::ZONE)->format('Y-m-d H:i'));
    }
}
