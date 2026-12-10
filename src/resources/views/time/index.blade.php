{{-- Czas pracy (C8): monitoring dnia konta, a z uprawnieniem `time.team` — karta każdej osoby zespołu z sumą i zadaniami
dnia („{kod} · {projekt} · {klient} · {zakres godzin}”). --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)

@section('title', text('board::layout.sections.time.label'))
@section('lead', text('board::time.lead', ['date' => local_date($today, 'dddd, D MMMM')]))

@section('page-actions')
    <a class="bd-btn" href="{{ route($zone . '.dashboard') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Back" />{{ text('board::time.back') }}</a>
@endsection

@section('content')
    @include('board::time._day', ['showFullView' => false])

    @if ($team !== null)
        <h2 class="bd-section-title">{{ text('board::time.team', ['total' => \Simplysmart\Board\Support\Duration::hours(\Simplysmart\Board\Queries\TimeDay::seconds($team->flatten()))]) }}</h2>
        @if ($team->isEmpty())
            <p class="bd-card bd-empty">{{ text('board::time.team_empty') }}</p>
        @else
            <div class="bd-grid">
                @foreach ($team as $tasks)
                    @php($person = $tasks->first()?->account)
                    <section class="bd-card" aria-label="{{ $person?->displayName() }}">
                        <div class="bd-card__header">
                            <span class="bd-person">@if ($person !== null)<x-board::avatar :account="$person" />@endif<span class="bd-table__primary">{{ $person?->displayName() }}</span></span>
                            <span class="bd-time-sum">{{ \Simplysmart\Board\Support\Duration::hours(\Simplysmart\Board\Queries\TimeDay::seconds($tasks)) }}</span>
                        </div>
                        <ul class="bd-list">
                            @foreach ($tasks as $task)
                                <li class="bd-list__item">
                                    <span class="bd-list__text">
                                        <span>{{ $task->name }}</span>
                                        <span class="bd-table__meta">{{ $task->project?->code }} · {{ $task->project?->name }} · {{ $task->project?->client?->displayName() ?? text('board::projects.no_client') }} · {{ $task->segments->first()?->started_at->format('H:i') }}–{{ $task->segments->last()?->ended_at?->format('H:i') ?? text('board::time.now') }}</span>
                                    </span>
                                    <span class="bd-time-sum">{{ \Simplysmart\Board\Support\Duration::hours(\Simplysmart\Board\Queries\TimeDay::seconds([$task])) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
        @endif
    @endif
@endsection
