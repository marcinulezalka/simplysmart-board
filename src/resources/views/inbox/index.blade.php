{{-- Dziennik Inbox (C11): każdy nowy wątek maila skrzynki, z dopasowanym zgłoszeniem (link) albo przyciskiem ręcznej
rejestracji. Zmienne: $entries. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)

@section('title', text('board::layout.sections.inbox.label'))
@section('lead', text('board::inbox.lead'))

@section('content')
    @if ($entries->isEmpty())
        <p class="bd-card bd-empty">{{ text('board::inbox.empty') }}</p>
    @else
        <div class="bd-card bd-card--flush bd-table-wrap">
            <table class="bd-table">
                <thead>
                    <tr>
                        <th scope="col">{{ text('board::inbox.number') }}</th>
                        <th scope="col">{{ text('board::inbox.subject') }}</th>
                        <th scope="col">{{ text('board::inbox.sender') }}</th>
                        <th scope="col">{{ text('board::inbox.received_at') }}</th>
                        <th scope="col">{{ text('board::inbox.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entries as $entry)
                        <tr>
                            <td class="bd-mono">{{ $entry->reference() }}</td>
                            <td class="bd-table__primary">{{ $entry->subject === '' ? text('board::inbox.no_subject') : $entry->subject }}</td>
                            <td class="bd-mono">{{ $entry->sender_email }}</td>
                            <td>{{ $entry->received_at === null ? text('board::mail.never') : local_date($entry->received_at, 'LLL') }}</td>
                            <td>
                                @if ($entry->ticket !== null)
                                    <a class="bd-badge bd-badge--success" href="{{ route($zone . '.tickets.show', $entry->ticket->token) }}">{{ text('board::inbox.status_registered', ['number' => $entry->ticket->reference()]) }}</a>
                                @elseif (auth($zone)->user()?->can(\Simplysmart\Board\Enums\BoardPermission::TicketsManage->value))
                                    <form method="POST" action="{{ route($zone . '.inbox.register', $entry->id) }}">
                                        @csrf
                                        <button class="bd-btn bd-btn--subtle" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::inbox.register') }}</button>
                                    </form>
                                @else
                                    <span class="bd-badge">{{ text('board::inbox.status_pending') }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
