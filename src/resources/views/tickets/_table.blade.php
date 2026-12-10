{{-- Tabela zgłoszeń (lista C4 i karta zgłoszeń projektu): numer, temat, klient, priorytet, przypisany, SLA, stan.
Zmienne: $tickets. --}}
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\Ticket::class)
<div class="bd-card bd-card--flush bd-table-wrap">
    <table class="bd-table">
        <thead>
            <tr>
                <th scope="col">{{ text_data($model, 'number') }}</th>
                <th scope="col">{{ text_data($model, 'name') }}</th>
                <th scope="col">{{ text_data($model, 'contractor_id') }}</th>
                <th scope="col">{{ text_data($model, 'priority') }}</th>
                <th scope="col">{{ text_data($model, 'assignee_id') }}</th>
                <th scope="col">{{ text('board::tickets.sla.title') }}</th>
                <th scope="col">{{ text_data($model, 'status') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tickets as $row)
                <tr>
                    <td class="bd-mono">{{ $row->reference() }}</td>
                    <td>
                        <a class="bd-table__primary" href="{{ route($zone . '.tickets.show', $row->token) }}">{{ $row->name }}</a>
                        @if ($row->project !== null)
                            <span class="bd-table__meta bd-mono">{{ $row->project->code }}</span>
                        @endif
                    </td>
                    <td>{{ $row->client?->displayName() ?? text('board::tickets.none') }}</td>
                    <td><x-board::status-badge :status="$row->priority" /></td>
                    <td>
                        @if ($row->assignee !== null)
                            <span class="bd-person"><x-board::avatar :account="$row->assignee" small />{{ $row->assignee->displayName() }}</span>
                        @else
                            <span class="bd-table__meta">{{ text('board::tickets.unassigned') }}</span>
                        @endif
                    </td>
                    <td><x-board::sla-badge :ticket="$row" /></td>
                    <td><x-board::status-badge :status="$row->status" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
