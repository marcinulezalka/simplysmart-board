{{-- Panel czasu pracy (D1) na pływającym panelu polygonu (docs/strefy.md → „Pływający panel akcji”, położenie z preferencji
konta): przycisk zegara, a po rozwinięciu bieżące zadanie z licznikiem hh:mm:ss liczonym od chwili startu z serwera
(przeżywa odświeżenie), stop, tytuł „Czego dotyczy czas” i lista projektów z wyszukiwarką i przyciskiem startu.
Start i stop idą JSON-em (resources/js/board.js), bez JS — zwykłym formularzem. Dołącza layouts.app dla konta
z `time.track` w organizacji. --}}
@inject('panelContext', \Simplysmart\Board\Support\BoardContext::class)
@inject('panelPreference', \Simplysmart\Polygon\FloatingPanel\FloatingPanelPreference::class)
@inject('panelTracker', \Simplysmart\Board\Time\TimeTracker::class)
@php
    $zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE;
    $Icon = \Simplysmart\Board\Enums\Icon::class;
    $panelAccount = $panelContext->account();
    $panelRunning = $panelTracker->running($panelAccount);
    $panelProjects = app(\Simplysmart\Board\Queries\ProjectList::class)->in($panelContext->organization(), \Simplysmart\Board\Enums\ProjectStatus::Active);
@endphp
<div class="pg-float pg-float--{{ $panelPreference->position($panelAccount)->value }} bd-float" data-pg-float data-bd-time-panel data-state-url="{{ route($zone . '.time.state') }}">
    <div class="pg-float__panel bd-float__panel" role="region" aria-label="{{ text('board::time.panel') }}">
        <button @class(['bd-btn', 'bd-btn--icon', 'bd-float__toggle', 'bd-float__toggle--running' => $panelRunning !== null]) type="button" data-pg-float-toggle aria-expanded="false" aria-label="{{ text('board::time.panel') }}" title="{{ text('board::time.panel') }}"><x-board::icon :icon="$Icon::Time" /></button>
        <div class="bd-float__body" data-pg-float-body hidden>
            <div class="bd-float__header">
                <h2 class="bd-card__title">{{ text('board::time.panel') }}</h2>
                <button class="bd-btn bd-btn--subtle bd-btn--icon" type="button" data-pg-float-close aria-label="{{ text('board::time.collapse') }}" title="{{ text('board::time.collapse') }}"><x-board::icon :icon="$Icon::Close" /></button>
            </div>
            <div class="bd-float__current">
                @if ($panelRunning !== null)
                    <span class="bd-table__primary">{{ $panelRunning->task->name }}</span>
                    <span class="bd-table__meta">{{ $panelRunning->task->project?->code }} · {{ $panelRunning->task->project?->client?->displayName() ?? text('board::projects.no_client') }}</span>
                    <span class="bd-float__timer bd-mono" data-bd-timer="{{ $panelRunning->started_at->toIso8601String() }}" role="timer">{{ \Simplysmart\Board\Support\Duration::clock($panelRunning->seconds()) }}</span>
                    <form method="POST" action="{{ route($zone . '.time.stop') }}" data-bd-time-action>
                        @csrf
                        <button class="bd-btn bd-btn--icon bd-btn--large bd-time-toggle bd-time-toggle--running" type="submit" aria-label="{{ text('board::time.stop') }}" title="{{ text('board::time.stop') }}"><x-board::icon :icon="$Icon::Stop" /></button>
                    </form>
                @else
                    <span class="bd-table__meta">{{ text('board::time.idle') }}</span>
                    <span class="bd-float__timer bd-mono">00:00:00</span>
                @endif
            </div>
            <label class="bd-label" for="panel-title">{{ text('board::time.what') }}</label>
            <input class="bd-input" id="panel-title" maxlength="{{ \Simplysmart\Board\Models\TimeTask::TITLE_MAX_LENGTH }}" placeholder="{{ text('board::time.title_placeholder') }}" data-bd-panel-title>
            <label class="bd-visually-hidden" for="panel-search">{{ text('board::time.search') }}</label>
            <div class="bd-search bd-float__search"><x-board::icon :icon="$Icon::Search" /><input class="bd-search__input" id="panel-search" type="search" placeholder="{{ text('board::time.search') }}" data-bd-panel-search></div>
            <ul class="bd-float__projects" data-bd-panel-projects>
                @foreach ($panelProjects as $project)
                    <li class="bd-list__item" data-bd-panel-project="{{ mb_strtolower($project->name . ' ' . $project->code . ' ' . ($project->client?->displayName() ?? '')) }}">
                        <span class="bd-list__text"><span>{{ $project->name }}</span><span class="bd-table__meta">{{ $project->code }} · {{ $project->client?->displayName() ?? text('board::projects.no_client') }}</span></span>
                        <form method="POST" action="{{ route($zone . '.time.start') }}" data-bd-time-start>
                            @csrf
                            <input type="hidden" name="title" value="" data-bd-panel-title-target>
                            <input type="hidden" name="project" value="{{ $project->token }}">
                            <button class="bd-btn bd-btn--icon bd-time-toggle" type="submit" aria-label="{{ text('board::time.start_on', ['project' => $project->name]) }}" title="{{ text('board::time.start') }}"><x-board::icon :icon="$Icon::Play" /></button>
                        </form>
                    </li>
                @endforeach
                <li class="bd-empty" data-bd-panel-empty hidden>{{ text('board::time.no_projects') }}</li>
            </ul>
            <p class="bd-hint bd-hint--danger" data-bd-time-error role="alert"></p>
        </div>
    </div>
</div>
