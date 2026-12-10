{{-- Monitoring czasu pracy konta (C1, karta pulpitu i ekran „Czas pracy”): suma dnia, start zadania (tytuł i projekt;
ten sam tytuł i projekt tego dnia dopisuje segment), zadania dnia z segmentami — godziny od–do (pole „do” zablokowane,
gdy licznik trwa), suma, start/stop i usunięcie segmentu z dwustopniowym potwierdzeniem (resources/js/board.js). Bez
JS formularze działają zwykłym wysłaniem. Zmienne: $showFullView (link „Cały widok”). --}}
@inject('dayContext', \Simplysmart\Board\Support\BoardContext::class)
@inject('dayClock', \Simplysmart\Board\Time\TimeClock::class)
@inject('dayTracker', \Simplysmart\Board\Time\TimeTracker::class)
@php
    $zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE;
    $Icon = \Simplysmart\Board\Enums\Icon::class;
    $dayOrganization = $dayContext->organization();
    $dayAccount = $dayContext->account();
    $dayTracker->running($dayAccount);
    $dayTasks = app(\Simplysmart\Board\Queries\TimeDay::class)->ofAccount($dayOrganization, $dayAccount, $dayClock->workDate($dayClock->now()));
    $dayProjects = app(\Simplysmart\Board\Queries\ProjectList::class)->in($dayOrganization, \Simplysmart\Board\Enums\ProjectStatus::Active);
@endphp
<section class="bd-card" aria-labelledby="time-day-title" data-bd-time-day>
    <div class="bd-card__header">
        <h2 class="bd-card__title" id="time-day-title">{{ text('board::time.monitoring') }}</h2>
        <span class="bd-time-total">{{ text('board::time.today', ['total' => \Simplysmart\Board\Support\Duration::hours(\Simplysmart\Board\Queries\TimeDay::seconds($dayTasks))]) }}</span>
        @if ($showFullView ?? false)
            <a class="bd-btn" href="{{ route($zone . '.time.index') }}">{{ text('board::time.full_view') }}</a>
        @endif
    </div>

    <form class="bd-time-start" method="POST" action="{{ route($zone . '.time.start') }}" data-bd-time-start>
        @csrf
        <label class="bd-visually-hidden" for="time-title">{{ text('board::time.title') }}</label>
        <input class="bd-input" id="time-title" name="title" maxlength="{{ \Simplysmart\Board\Models\TimeTask::TITLE_MAX_LENGTH }}" placeholder="{{ text('board::time.title_placeholder') }}" value="{{ old('title') }}">
        <label class="bd-visually-hidden" for="time-project">{{ text('board::time.project') }}</label>
        <select class="bd-input bd-select" id="time-project" name="project">
            @foreach ($dayProjects as $project)
                <option value="{{ $project->token }}" @selected(old('project') === $project->token)>{{ $project->name }} · {{ $project->client?->displayName() ?? text('board::projects.no_client') }}</option>
            @endforeach
        </select>
        <button class="bd-btn bd-btn--primary bd-btn--icon bd-btn--large" type="submit" aria-label="{{ text('board::time.start') }}" title="{{ text('board::time.start') }}"><x-board::icon :icon="$Icon::Play" /></button>
        <p class="bd-hint bd-hint--danger bd-time-start__error" data-bd-time-error role="alert">{{ $errors->first('title') ?: $errors->first('project') }}</p>
    </form>

    @if ($dayTasks->isEmpty())
        <p class="bd-empty">{{ text('board::time.empty') }}</p>
    @else
        <ul class="bd-time-list">
            @foreach ($dayTasks as $task)
                @php($taskRunning = $task->segments->contains(static fn ($segment): bool => $segment->isRunning()))
                <li class="bd-time-task">
                    <div class="bd-time-task__row">
                        <span @class(['bd-time-dot', 'bd-time-dot--running' => $taskRunning]) aria-hidden="true"></span>
                        <span class="bd-list__text">
                            <span class="bd-table__primary">{{ $task->name }}</span>
                            <span class="bd-table__meta">{{ $task->project?->code }} · {{ $task->project?->client?->displayName() ?? text('board::projects.no_client') }} · {{ text('board::time.entries', ['count' => $task->segments->count()]) }}</span>
                        </span>
                        <span class="bd-time-sum">{{ \Simplysmart\Board\Support\Duration::hours(\Simplysmart\Board\Queries\TimeDay::seconds([$task])) }}</span>
                        @if ($taskRunning)
                            <form method="POST" action="{{ route($zone . '.time.stop') }}" data-bd-time-action>
                                @csrf
                                <button class="bd-btn bd-btn--icon bd-time-toggle bd-time-toggle--running" type="submit" aria-label="{{ text('board::time.stop') }}" title="{{ text('board::time.stop') }}"><x-board::icon :icon="$Icon::Stop" /></button>
                            </form>
                        @else
                            <form method="POST" action="{{ route($zone . '.time.start') }}" data-bd-time-action>
                                @csrf
                                <input type="hidden" name="title" value="{{ $task->name }}">
                                <input type="hidden" name="project" value="{{ $task->project?->token }}">
                                <button class="bd-btn bd-btn--icon bd-time-toggle" type="submit" aria-label="{{ text('board::time.resume') }}" title="{{ text('board::time.resume') }}"><x-board::icon :icon="$Icon::Play" /></button>
                            </form>
                        @endif
                    </div>
                    <ol class="bd-time-segments">
                        @foreach ($task->segments as $segment)
                            <li class="bd-time-segment">
                                <form class="bd-time-segment__form" method="POST" action="{{ route($zone . '.time.segments.update', $segment->token) }}">
                                    @csrf
                                    @method('PATCH')
                                    <span class="bd-table__meta">{{ text('board::time.entry', ['number' => $loop->iteration]) }}</span>
                                    <label class="bd-visually-hidden" for="from-{{ $segment->token }}">{{ text('board::time.from') }}</label>
                                    <input class="bd-input bd-time-input" id="from-{{ $segment->token }}" type="time" name="from" value="{{ $segment->started_at->format('H:i') }}" required>
                                    <label class="bd-visually-hidden" for="to-{{ $segment->token }}">{{ text('board::time.to') }}</label>
                                    <input class="bd-input bd-time-input" id="to-{{ $segment->token }}" type="time" name="to" value="{{ $segment->ended_at?->format('H:i') }}" @disabled($segment->isRunning())>
                                    <span class="bd-time-sum">{{ \Simplysmart\Board\Support\Duration::hours($segment->seconds()) }}</span>
                                    <button class="bd-btn bd-btn--subtle bd-btn--icon" type="submit" aria-label="{{ text('board::time.save') }}" title="{{ text('board::time.save') }}"><x-board::icon :icon="$Icon::Save" /></button>
                                </form>
                                <form method="POST" action="{{ route($zone . '.time.segments.destroy', $segment->token) }}" data-bd-confirm>
                                    @csrf
                                    @method('DELETE')
                                    <button class="bd-btn bd-btn--subtle bd-btn--icon bd-confirm" type="submit" aria-label="{{ text('board::time.delete') }}" title="{{ text('board::time.delete') }}" data-bd-confirm-label="{{ text('board::time.confirm') }}"><x-board::icon :icon="$Icon::Delete" /></button>
                                </form>
                            </li>
                        @endforeach
                    </ol>
                </li>
            @endforeach
        </ul>
    @endif
</section>
