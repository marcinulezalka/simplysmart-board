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

namespace Simplysmart\Board\Tests\Integration\Time;

use Carbon\CarbonImmutable;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\TimeSegment;
use Simplysmart\Board\Models\TimeTask;
use Simplysmart\Board\Tests\Integration\BoardTestCase;
use Simplysmart\Board\Time\TimeTracker;

/**
 * Czas pracy (etap 4, C1, C8, D1): start i stop JSON-em, jeden trwający licznik na konto, dopisanie segmentu do
 * zadania z dziś, koniec segmentu po limicie i o północy, edycja godzin, usunięcie, widok zespołu i uprawnienia.
 */
class TimeTrackingTest extends BoardTestCase
{
    private const string ZONE = 'Europe/Warsaw';

    private Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.timezone' => self::ZONE, 'board.time.max_running_hours' => 10]);
        date_default_timezone_set(self::ZONE);
        $this->project = new Project();
        $this->project->forceFill(['organization_id' => $this->organization->id, 'name' => 'Sklep B2B', 'code' => 'WEB-1', 'status' => 'active'])->save();
    }

    public function test_start_appends_to_todays_task_and_keeps_one_running_timer(): void
    {
        $this->signInWithRole('developer');
        $this->travelTo(CarbonImmutable::parse('2026-12-10 09:00', self::ZONE));

        $this->postJson(route('board.time.start'), ['title' => 'Analiza logów SMTP', 'project' => $this->project->token])->assertOk()->assertJson(['appended' => false]);
        $this->travel(30)->minutes();
        $this->postJson(route('board.time.start'), ['title' => 'Inne zadanie', 'project' => $this->project->token])->assertOk();
        $this->travel(15)->minutes();
        $this->postJson(route('board.time.start'), ['title' => '  analiza   LOGÓW smtp ', 'project' => $this->project->token])
            ->assertOk()
            ->assertJson(['appended' => true, 'message' => text('board::time.appended')]);

        $this->assertSame(2, TimeTask::query()->count());
        $this->assertSame(1, TimeSegment::query()->whereNull('ended_at')->count());
        $this->assertSame(2, TimeTask::query()->where('title_key', 'analiza logów smtp')->sole()->segments()->count());

        $state = $this->getJson(route('board.time.state'))->assertOk();
        $this->assertSame('Analiza logów SMTP', $state->json('running.title'));
        $this->assertSame(45 * 60, $state->json('today_seconds'));

        $this->postJson(route('board.time.stop'))->assertOk();
        $this->assertSame(0, TimeSegment::query()->whereNull('ended_at')->count());
    }

    public function test_starting_without_a_title_is_refused(): void
    {
        $this->signInWithRole('developer');

        $this->postJson(route('board.time.start'), ['title' => '', 'project' => $this->project->token])->assertUnprocessable()->assertJsonPath('errors.title.0', text('board::time.errors.title'));
        $this->assertSame(0, TimeTask::query()->count());
    }

    public function test_a_forgotten_timer_stops_at_the_limit_or_at_midnight(): void
    {
        $account = $this->signInWithRole('developer');
        $tracker = app(TimeTracker::class);

        $tracker->start($this->organization, $account, $this->project, 'Wdrożenie', CarbonImmutable::parse('2026-12-10 08:00', self::ZONE));
        $this->assertNull($tracker->running($account, CarbonImmutable::parse('2026-12-10 19:00', self::ZONE)));
        $this->assertSame('18:00', TimeSegment::query()->sole()->ended_at?->format('H:i'));

        $tracker->start($this->organization, $account, $this->project, 'Nocka', CarbonImmutable::parse('2026-12-10 20:00', self::ZONE));
        $tracker->stop($account, CarbonImmutable::parse('2026-12-11 02:00', self::ZONE));
        $night = TimeSegment::query()->where('name', 'Nocka')->sole();
        $this->assertSame('2026-12-11 00:00', $night->ended_at?->format('Y-m-d H:i'));
    }

    public function test_hours_are_edited_and_an_entry_deleted_with_its_empty_task(): void
    {
        $account = $this->signInWithRole('developer');
        $tracker = app(TimeTracker::class);
        $tracker->start($this->organization, $account, $this->project, 'Makiety', CarbonImmutable::parse('2026-12-10 09:00', self::ZONE));
        $tracker->stop($account, CarbonImmutable::parse('2026-12-10 10:00', self::ZONE));
        $segment = TimeSegment::query()->sole();

        $this->patch(route('board.time.segments.update', $segment->token), ['from' => '08:30', 'to' => '10:15'])->assertSessionHasNoErrors();
        $this->assertSame(105 * 60, $segment->refresh()->seconds());
        $this->patch(route('board.time.segments.update', $segment->token), ['from' => '11:00', 'to' => '10:00'])->assertSessionHasErrors('to');

        $this->delete(route('board.time.segments.destroy', $segment->token))->assertRedirect();
        $this->assertSame(0, TimeTask::query()->count());
    }

    public function test_another_persons_entry_is_not_found(): void
    {
        $other = $this->zoneStaff('inny@example.com', 'Inna Osoba', [$this->organization->id => ['developer']]);
        $this->assertInstanceOf(BoardAccount::class, $other);
        $tracker = app(TimeTracker::class);
        $tracker->start($this->organization, $other, $this->project, 'Cudze', CarbonImmutable::parse('2026-12-10 09:00', self::ZONE));
        $this->signInWithRole('developer');

        $this->delete(route('board.time.segments.destroy', TimeSegment::query()->sole()->token))->assertNotFound();
    }

    public function test_the_dashboard_and_the_team_view_show_todays_time(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-10 12:00', self::ZONE));
        $developer = $this->zoneStaff('dev@example.com', 'Dawid Developer', [$this->organization->id => ['developer']]);
        $this->assertInstanceOf(BoardAccount::class, $developer);
        app(TimeTracker::class)->start($this->organization, $developer, $this->project, 'Integracja płatności', CarbonImmutable::parse('2026-12-10 10:00', self::ZONE));

        $this->signInWithRole('manager');
        $this->get(route('board.dashboard'))->assertOk()->assertSee(text('board::time.monitoring'))->assertSee('data-bd-time-panel', false);
        $this->get(route('board.time.index'))->assertOk()->assertSee('Dawid Developer')->assertSee('Integracja płatności')->assertSee('2 h 00');
    }

    public function test_without_time_permissions_the_screens_and_panel_are_hidden(): void
    {
        $this->signInWithRole('guest');

        $this->get(route('board.time.index'))->assertForbidden();
        $this->postJson(route('board.time.start'), ['title' => 'X', 'project' => $this->project->token])->assertForbidden();
        $this->get(route('board.dashboard'))->assertOk()->assertDontSee('data-bd-time-panel', false);
    }
}
