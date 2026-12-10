{{-- Portal klienta: zgłoszenia klienta (numer, temat, projekt, stan, data) i „Nowe zgłoszenie”. --}}
@extends('board::layouts.portal')
@php($zone = \Simplysmart\Board\Providers\ClientPortalServiceProvider::ZONE)

@section('title', text('board::layout.sections.tickets.label'))
@section('lead', text('board::portal.lead'))

@section('page-actions')
    <a class="bd-btn bd-btn--primary" href="{{ route($zone . '.tickets.create') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::tickets.new') }}</a>
@endsection

@section('content')
    @if ($tickets->isEmpty())
        <p class="bd-card bd-empty">{{ text('board::portal.empty') }}</p>
    @else
        <div class="bd-card bd-card--flush">
            <div class="bd-table-wrap">
                <table class="bd-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ text('board::portal.number') }}</th>
                            <th scope="col">{{ text('board::portal.subject') }}</th>
                            <th scope="col">{{ text_data('board::' . \Simplysmart\Board\Models\Ticket::class, 'project_id') }}</th>
                            <th scope="col">{{ text('board::portal.status') }}</th>
                            <th scope="col">{{ text('board::portal.created_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr>
                                <td class="bd-mono">{{ $ticket->reference() }}</td>
                                <td><a class="bd-table__primary" href="{{ route($zone . '.tickets.show', $ticket->token) }}">{{ $ticket->name }}</a></td>
                                <td>{{ $ticket->project?->name ?? text('board::tickets.none') }}</td>
                                <td><x-board::status-badge :status="$ticket->status" /></td>
                                <td>{{ $ticket->created_at === null ? '' : local_date($ticket->created_at, 'L') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
