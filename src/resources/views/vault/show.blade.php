{{-- Wpis sejfu (C7): pola wpisu z sekretem (podgląd po PIN-ie — modal albo formularz bez JS), notatki, dostępy osób,
dziennik dostępu (kto, kiedy, co, adres) i link czasowy (ważność do 24 h, adres pokazany raz po utworzeniu); „Edytuj
wpis” z prawem zmiany. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\VaultEntry::class)

@section('title', $entry->name)
@section('lead')<span class="bd-mono">{{ $entry->project?->code }}</span> · {{ $entry->project?->name }} · {{ $entry->project?->client?->displayName() ?? text('board::projects.no_client') }}@endsection

@section('page-actions')
    <a class="bd-btn bd-btn--subtle" href="{{ route($zone . '.vault.index') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Back" />{{ text('board::vault.title') }}</a>
    @if ($canEdit)
        <a class="bd-btn" href="{{ route($zone . '.vault.edit', $entry->token) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Edit" />{{ text('board::vault.edit') }}</a>
    @endif
@endsection

@section('content')
    <div class="bd-split">
        <section class="bd-card" aria-labelledby="entry-fields">
            <h2 class="bd-card__title" id="entry-fields">{{ text('board::vault.fields') }}</h2>
            <dl class="bd-details">
                <dt>{{ text_data($model, 'kind') }}</dt><dd>{{ $entry->kind->label() }}</dd>
                <dt>{{ text_data($model, 'url') }}</dt><dd class="bd-mono">{{ $entry->url ?? text('board::projects.none') }}</dd>
                <dt>{{ text_data($model, 'login') }}</dt><dd class="bd-mono">{{ $entry->login ?? text('board::projects.none') }}</dd>
                <dt>{{ text_data($model, 'secret') }}</dt><dd>@include('board::vault._secret', ['entry' => $entry])</dd>
            </dl>
            @if ($revealed === null)
                <noscript>
                    <form class="bd-inline-form" method="POST" action="{{ route($zone . '.vault.reveal', $entry->token) }}">
                        @csrf
                        <x-board::field id="reveal-pin" name="pin" type="password" inputmode="numeric" autocomplete="off" :label="text('board::vault.pin.label')" required />
                        <button class="bd-btn bd-btn--primary" type="submit">{{ text('board::vault.show_secret') }}</button>
                    </form>
                </noscript>
            @endif
            @if ($entry->notes !== null)
                <p class="bd-text">{{ $entry->notes }}</p>
            @endif
        </section>

        <aside class="bd-card" aria-labelledby="entry-link">
            <h2 class="bd-card__title" id="entry-link">{{ text('board::vault.link.title') }}</h2>
            @if ($linkUrl !== null)
                <p class="bd-message" role="status">{{ text('board::vault.link.created') }}</p>
                <input class="bd-input bd-mono" readonly value="{{ $linkUrl }}" aria-label="{{ text('board::vault.link.title') }}" onfocus="this.select()">
            @endif
            <form class="bd-inline-form" method="POST" action="{{ route($zone . '.vault.links.store', $entry->token) }}">
                @csrf
                <x-board::select id="link-hours" name="hours" :label="text('board::vault.link.validity')" :options="[1 => '1 h', 4 => '4 h', 8 => '8 h', 24 => '24 h']" selected="1" />
                <button class="bd-btn" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::vault.link.create') }}</button>
            </form>
            <p class="bd-hint">{{ text('board::vault.link.hint') }}</p>

            <h2 class="bd-card__title">{{ text('board::vault.grants') }}</h2>
            <ul class="bd-list">
                @forelse ($entry->grants as $grant)
                    <li class="bd-list__item"><span class="bd-list__text">{{ $grant->account?->displayName() }}</span><span class="bd-badge">{{ $grant->level->label() }}</span></li>
                @empty
                    <li class="bd-list__item bd-empty">{{ text('board::vault.grants_team') }}</li>
                @endforelse
            </ul>
        </aside>

        <section class="bd-card bd-card--flush bd-grid__wide" aria-labelledby="entry-log">
            <div class="bd-card__header"><h2 class="bd-card__title" id="entry-log">{{ text('board::vault.log') }}</h2></div>
            @if ($log->isEmpty())
                <p class="bd-empty bd-card__body">{{ text('board::vault.log_empty') }}</p>
            @else
                <div class="bd-table-wrap">
                    <table class="bd-table">
                        <thead><tr><th scope="col">{{ text('board::vault.log_when') }}</th><th scope="col">{{ text('board::vault.log_who') }}</th><th scope="col">{{ text('board::vault.log_what') }}</th><th scope="col">{{ text('board::vault.log_ip') }}</th></tr></thead>
                        <tbody>
                            @foreach ($log as $access)
                                <tr>
                                    <td>{{ local_date($access->created_at, 'LLL') }}</td>
                                    <td>{{ $access->account?->displayName() ?? text('board::vault.log_link') }}</td>
                                    <td><x-board::status-badge :status="$access->action" /></td>
                                    <td class="bd-mono">{{ $access->ip }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    @include('board::vault._pin-dialog')
@endsection
