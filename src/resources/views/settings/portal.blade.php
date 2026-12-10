{{-- Ustawienia → Portal klienta: osoby klientów z dostępem (konto, klient, od kiedy, odebranie z dwustopniowym
potwierdzeniem jak usuwanie czasu) i formularz nadania dostępu (klient, imię i nazwisko, e-mail). --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)

@section('title', text('board::portal.access.title'))
@section('lead', text('board::portal.access.lead', ['url' => route(\Simplysmart\Board\Providers\ClientPortalServiceProvider::ZONE . '.home')]))

@section('page-actions')
    <a class="bd-btn bd-btn--subtle" href="{{ route($zone . '.settings.index') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Back" />{{ text('board::layout.sections.settings.label') }}</a>
@endsection

@section('content')
    <section class="bd-card bd-card--flush" aria-labelledby="portal-accounts">
        <div class="bd-card__header"><h2 class="bd-card__title" id="portal-accounts">{{ text('board::portal.access.accounts') }}</h2></div>
        @if ($accesses->isEmpty())
            <p class="bd-empty bd-card__body">{{ text('board::portal.access.empty') }}</p>
        @else
            <div class="bd-table-wrap">
                <table class="bd-table">
                    <thead><tr><th scope="col">{{ text('board::portal.access.name') }}</th><th scope="col">{{ text('board::portal.access.email') }}</th><th scope="col">{{ text('board::portal.access.client') }}</th><th scope="col"><span class="bd-visually-hidden">{{ text('board::portal.access.revoke') }}</span></th></tr></thead>
                    <tbody>
                        @foreach ($accesses as $access)
                            <tr>
                                <td class="bd-table__primary">{{ $access->account?->displayName() }}</td>
                                <td class="bd-mono">{{ $access->account?->email }}</td>
                                <td>{{ $access->client?->displayName() }}</td>
                                <td>
                                    <form method="POST" action="{{ route($zone . '.settings.portal.destroy', $access->id) }}" data-bd-confirm>
                                        @csrf
                                        @method('DELETE')
                                        <button class="bd-btn bd-btn--subtle" type="submit" data-bd-confirm-label="{{ text('board::time.confirm') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Delete" />{{ text('board::portal.access.revoke') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <form class="bd-card bd-form" method="POST" action="{{ route($zone . '.settings.portal.store') }}" autocomplete="off">
        @csrf
        <h2 class="bd-card__title">{{ text('board::portal.access.grant') }}</h2>
        <div class="bd-form__grid">
            <x-board::select wide id="client" name="client" :label="text('board::portal.access.client')" :options="$clients->mapWithKeys(static fn ($client): array => [$client->token => $client->displayName()])->all()" :selected="old('client')" :placeholder="text('board::tickets.none')" />
            <x-board::field id="name" name="name" :label="text('board::portal.access.name')" :value="old('name')" required maxlength="255" />
            <x-board::field id="email" name="email" type="email" :label="text('board::portal.access.email')" :value="old('email')" required maxlength="255" />
        </div>
        <p class="bd-hint">{{ text('board::portal.access.hint') }}</p>
        <div class="bd-action-bar">
            <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::portal.access.grant') }}</button>
        </div>
    </form>
@endsection
