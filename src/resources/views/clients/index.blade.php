{{-- Klienci (C9): wyszukiwarka (`?q=`), tabela — klient (z NIP-em), kontakt główny, liczba projektów i zgłoszeń. Opiekun,
SLA i portal dochodzą w etapach 3 i 8. „Nowy klient” z uprawnieniem `clients.manage`. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)

@section('title', text('board::layout.sections.clients.label'))

@section('page-actions')
    @if (Route::has($zone . '.clients.create') && auth($zone)->user()?->can(\Simplysmart\Board\Enums\BoardPermission::ClientsManage->value))
        <a class="bd-btn bd-btn--primary" href="{{ route($zone . '.clients.create') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::clients.new') }}</a>
    @endif
@endsection

@section('content')
    <form class="bd-search" method="GET" action="{{ route($zone . '.clients.index') }}" role="search">
        <label class="bd-visually-hidden" for="client-search">{{ text('board::clients.search') }}</label>
        <x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Search" />
        <input class="bd-search__input" id="client-search" type="search" name="q" value="{{ $term }}" placeholder="{{ text('board::clients.search') }}" maxlength="100">
    </form>

    @if ($clients->isEmpty())
        <p class="bd-card bd-empty">{{ text('board::clients.empty') }}</p>
    @else
        <div class="bd-card bd-card--flush bd-table-wrap">
            <table class="bd-table">
                <thead>
                    <tr>
                        <th scope="col">{{ text('board::clients.company') }}</th>
                        <th scope="col">{{ text('board::clients.contact') }}</th>
                        <th scope="col" class="bd-table__number">{{ text('board::clients.projects') }}</th>
                        <th scope="col" class="bd-table__number">{{ text('board::clients.tickets') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clients as $client)
                        @php($contact = $client->contacts->first())
                        <tr>
                            <td>
                                <span class="bd-table__primary">{{ $client->displayName() }}</span>
                                @if ($client->formattedNip() !== null)
                                    <span class="bd-table__meta bd-mono">{{ $client->formattedNip() }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($contact !== null)
                                    {{ $contact->name }}
                                    <span class="bd-table__meta">{{ $contact->email ?? $contact->phone }}</span>
                                @else
                                    <span class="bd-table__meta">{{ $client->email ?? $client->phone ?? text('board::projects.none') }}</span>
                                @endif
                            </td>
                            <td class="bd-table__number">{{ $projectCounts[$client->id] ?? 0 }}</td>
                            <td class="bd-table__number">{{ $ticketCounts[$client->id] ?? 0 }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
