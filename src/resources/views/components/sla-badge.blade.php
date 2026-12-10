{{-- Plakietka terminu SLA zgłoszenia (Tickets\SlaStatus): pozostały czas, ostrzeżenie w ostatnich godzinach,
przekroczenie; rozwiązane i bez terminu — kreska. Props: $ticket. --}}
@props(['ticket'])
@php($sla = \Simplysmart\Board\Tickets\SlaStatus::of($ticket))
@if ($sla === null)
    <span {{ $attributes->class(['bd-table__meta']) }}>{{ text('board::tickets.none') }}</span>
@else
    <span {{ $attributes->class(['bd-badge', 'bd-badge--' . $sla->tone]) }} title="{{ local_date($ticket->sla_due_at, 'LLL') }}">{{ $sla->label }}</span>
@endif
