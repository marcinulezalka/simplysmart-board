{{-- Widok projektu (C3, część etapu 2): nagłówek z kodem i stanem, karta szczegółów (klient, etap, opiekun, terminy,
budżet, stawka), zespół, kamienie milowe (dodanie i przełączenie z `projects.manage`), zgłoszenia projektu i notatki (dopisuje każdy
z podglądem projektów). Czas projektu dochodzi w etapie 4. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\Project::class)
@php($canManage = auth($zone)->user()?->can(\Simplysmart\Board\Enums\BoardPermission::ProjectsManage->value) === true)

@section('title', $project->name)
@section('lead')<span class="bd-mono">{{ $project->code }}</span> · {{ $project->client?->displayName() ?? text('board::projects.no_client') }}@endsection

@section('page-actions')
    <x-board::status-badge :status="$project->status" />
    @if ($canManage)
        <a class="bd-btn" href="{{ route($zone . '.projects.edit', $project->token) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Edit" />{{ text('board::projects.edit') }}</a>
    @endif
@endsection

@section('content')
    <div class="bd-grid">
        <section class="bd-card" aria-labelledby="project-details">
            <h2 class="bd-card__title" id="project-details">{{ text('board::projects.details') }}</h2>
            <dl class="bd-details">
                <dt>{{ text_data($model, 'stage_id') }}</dt><dd>{{ $project->stage?->translatedName() ?? text('board::projects.none') }}</dd>
                <dt>{{ text_data($model, 'queue_id') }}</dt><dd>{{ $project->queue?->name ?? text('board::projects.none') }}</dd>
                <dt>{{ text_data($model, 'manager_id') }}</dt><dd>{{ $project->manager?->displayName() ?? text('board::projects.none') }}</dd>
                <dt>{{ text_data($model, 'starts_on') }}</dt><dd>{{ $project->starts_on === null ? text('board::projects.none') : local_date($project->starts_on) }}</dd>
                <dt>{{ text_data($model, 'due_on') }}</dt><dd>{{ $project->due_on === null ? text('board::projects.none') : local_date($project->due_on) }}</dd>
                <dt>{{ text_data($model, 'budget') }}</dt><dd>{{ $project->budget === null ? text('board::projects.none') : local_money($project->budget / 100) }}</dd>
                <dt>{{ text_data($model, 'hourly_rate') }}</dt><dd>{{ $project->hourly_rate === null ? text('board::projects.none') : local_money($project->hourly_rate / 100) }}</dd>
            </dl>
            @if ($project->description !== null)
                <p class="bd-text">{{ $project->description }}</p>
            @endif
        </section>

        <section class="bd-card" aria-labelledby="project-team">
            <h2 class="bd-card__title" id="project-team">{{ text('board::projects.team') }}</h2>
            <ul class="bd-list">
                @forelse ($project->members as $member)
                    @if ($member->account !== null)
                        <li class="bd-list__item"><x-board::avatar :account="$member->account" />{{ $member->account->displayName() }}</li>
                    @endif
                @empty
                    <li class="bd-list__item bd-empty">{{ text('board::projects.none') }}</li>
                @endforelse
            </ul>
        </section>

        <section class="bd-card" aria-labelledby="project-milestones">
            <h2 class="bd-card__title" id="project-milestones">{{ text('board::projects.milestones.title') }}</h2>
            <ul class="bd-list">
                @forelse ($project->milestones->sortBy(static fn ($milestone): string => $milestone->due_on?->format('Y-m-d') ?? '9999') as $milestone)
                    <li class="bd-list__item @if ($milestone->isCompleted()) bd-list__item--done @endif">
                        <span class="bd-list__text">{{ $milestone->name }}<span class="bd-table__meta">{{ $milestone->due_on === null ? '' : local_date($milestone->due_on) }}</span></span>
                        @if ($canManage)
                            <form method="POST" action="{{ route($zone . '.projects.milestones.toggle', [$project->token, $milestone->token]) }}">
                                @csrf
                                @method('PATCH')
                                <button class="bd-btn bd-btn--subtle bd-btn--icon" type="submit" aria-label="{{ $milestone->isCompleted() ? text('board::projects.milestones.reopen') : text('board::projects.milestones.complete') }}" title="{{ $milestone->isCompleted() ? text('board::projects.milestones.reopen') : text('board::projects.milestones.complete') }}"><x-board::icon :icon="$milestone->isCompleted() ? \Simplysmart\Board\Enums\Icon::Undo : \Simplysmart\Board\Enums\Icon::Check" /></button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li class="bd-list__item bd-empty">{{ text('board::projects.milestones.empty') }}</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form class="bd-inline-form" method="POST" action="{{ route($zone . '.projects.milestones.store', $project->token) }}">
                    @csrf
                    <x-board::field id="milestone-name" name="name" :label="text('board::projects.milestones.add')" required maxlength="255" />
                    <x-board::field id="milestone-due" name="due_on" type="date" :label="text_data('board::' . \Simplysmart\Board\Models\Milestone::class, 'due_on')" />
                    <button class="bd-btn" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::projects.milestones.add') }}</button>
                </form>
            @endif
        </section>

        <section class="bd-card bd-card--flush bd-grid__wide" aria-labelledby="project-tickets">
            <div class="bd-card__header">
                <h2 class="bd-card__title" id="project-tickets">{{ text('board::tickets.project_tickets') }}</h2>
                @if (auth($zone)->user()?->can(\Simplysmart\Board\Enums\BoardPermission::TicketsManage->value))
                    <a class="bd-btn" href="{{ route($zone . '.tickets.create', ['project' => $project->token]) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::tickets.new') }}</a>
                @endif
            </div>
            @if ($tickets->isEmpty())
                <p class="bd-empty bd-card__body">{{ text('board::tickets.project_tickets_empty') }}</p>
            @else
                @include('board::tickets._table', ['tickets' => $tickets])
            @endif
        </section>

        <section class="bd-card bd-grid__wide" aria-labelledby="project-notes">
            <h2 class="bd-card__title" id="project-notes">{{ text('board::projects.notes.title') }}</h2>
            <form class="bd-form" method="POST" action="{{ route($zone . '.projects.notes.store', $project->token) }}">
                @csrf
                <x-board::textarea id="note-body" name="body" :label="text('board::projects.notes.add')" rows="3" required maxlength="{{ \Simplysmart\Board\Models\ProjectNote::BODY_MAX_LENGTH }}" />
                <div class="bd-action-bar"><button class="bd-btn bd-btn--primary" type="submit">{{ text('board::projects.notes.add') }}</button></div>
            </form>
            <ul class="bd-list">
                @forelse ($project->notes->sortByDesc('id') as $note)
                    <li class="bd-note">
                        <span class="bd-table__meta">{{ $note->author?->displayName() ?? text('board::projects.none') }} · {{ $note->created_at === null ? '' : local_date($note->created_at) }}</span>
                        <p class="bd-text">{{ $note->body }}</p>
                    </li>
                @empty
                    <li class="bd-list__item bd-empty">{{ text('board::projects.notes.empty') }}</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
