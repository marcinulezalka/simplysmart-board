{{-- Pulpit strefy `board` (C1): kafelki sekcji konta (Navigation\BoardNavigation), a z podglądem zgłoszeń i projektów —
karty „Kolejka SLA” (najbliższe terminy), „Projekty w toku” i „Ostatnie zgłoszenia” (Http\Controllers\DashboardController;
null — karta ukryta) oraz monitoring czasu pracy z `time.track` (time._day). --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($tiles = array_filter(array_merge(...array_values($navigation)), static fn ($tile): bool => ! $tile->current))

@section('title', text('board::layout.sections.dashboard.label'))
@section('lead', text('board::layout.dashboard.lead'))

@section('content')
    @if ($tracksTime)
        @include('board::time._day', ['showFullView' => true])
    @endif

    @if ($slaQueue !== null || $activeProjects !== null)
        <div class="bd-grid">
            @if ($slaQueue !== null)
                <section class="bd-card" aria-labelledby="dashboard-sla">
                    <div class="bd-card__header">
                        <h2 class="bd-card__title" id="dashboard-sla">{{ text('board::tickets.dashboard.sla_queue') }}</h2>
                        <a class="bd-link" href="{{ route($zone . '.tickets.index') }}">{{ text('board::tickets.dashboard.all') }}</a>
                    </div>
                    <ul class="bd-list">
                        @forelse ($slaQueue as $ticket)
                            <li class="bd-list__item">
                                <span class="bd-list__text"><a class="bd-table__primary" href="{{ route($zone . '.tickets.show', $ticket->token) }}">{{ $ticket->name }}</a><span class="bd-table__meta"><span class="bd-mono">{{ $ticket->reference() }}</span> · {{ $ticket->client?->displayName() ?? text('board::tickets.none') }}</span></span>
                                <x-board::sla-badge :ticket="$ticket" />
                            </li>
                        @empty
                            <li class="bd-list__item bd-empty">{{ text('board::tickets.dashboard.sla_empty') }}</li>
                        @endforelse
                    </ul>
                </section>
            @endif

            @if ($activeProjects !== null)
                <section class="bd-card" aria-labelledby="dashboard-projects">
                    <div class="bd-card__header">
                        <h2 class="bd-card__title" id="dashboard-projects">{{ text('board::tickets.dashboard.active_projects') }}</h2>
                        <a class="bd-link" href="{{ route($zone . '.projects.index', [\Simplysmart\Board\Enums\ProjectStatus::PARAMETER => \Simplysmart\Board\Enums\ProjectStatus::Active->value]) }}">{{ text('board::tickets.dashboard.all') }}</a>
                    </div>
                    <ul class="bd-list">
                        @forelse ($activeProjects as $project)
                            <li class="bd-list__item">
                                <span class="bd-list__text"><a class="bd-table__primary" href="{{ route($zone . '.projects.show', $project->token) }}">{{ $project->name }}</a><span class="bd-table__meta"><span class="bd-mono">{{ $project->code }}</span> · {{ $project->client?->displayName() ?? text('board::projects.no_client') }}</span></span>
                                <span class="bd-table__meta">{{ $project->due_on === null ? '' : local_date($project->due_on) }}</span>
                            </li>
                        @empty
                            <li class="bd-list__item bd-empty">{{ text('board::tickets.dashboard.projects_empty') }}</li>
                        @endforelse
                    </ul>
                </section>
            @endif

            @if ($recentTickets !== null)
                <section class="bd-card" aria-labelledby="dashboard-recent">
                    <h2 class="bd-card__title" id="dashboard-recent">{{ text('board::tickets.dashboard.recent') }}</h2>
                    <ul class="bd-list">
                        @forelse ($recentTickets as $ticket)
                            <li class="bd-list__item">
                                <span class="bd-list__text"><a class="bd-table__primary" href="{{ route($zone . '.tickets.show', $ticket->token) }}">{{ $ticket->name }}</a><span class="bd-table__meta"><span class="bd-mono">{{ $ticket->reference() }}</span> · {{ $ticket->client?->displayName() ?? text('board::tickets.none') }}</span></span>
                                <x-board::status-badge :status="$ticket->status" />
                            </li>
                        @empty
                            <li class="bd-list__item bd-empty">{{ text('board::tickets.dashboard.recent_empty') }}</li>
                        @endforelse
                    </ul>
                </section>
            @endif
        </div>
    @endif

    @if ($tiles !== [])
        <ul class="bd-tiles">
            @foreach ($tiles as $tile)
                <li>
                    <a class="bd-tile" href="{{ $tile->url }}">
                        <x-board::icon :icon="$tile->item->icon" />
                        <span class="bd-tile__title">{{ $tile->item->label }}</span>
                        <span class="bd-tile__text">{{ $tile->item->description }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
