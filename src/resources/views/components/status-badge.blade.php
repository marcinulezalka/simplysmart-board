{{-- Plakietka wartości enumu z etykietą i tonem (`label()`, `tone()`: stan projektu, stan i priorytet zgłoszenia). Props: $status. --}}
@props(['status'])
<span {{ $attributes->class(['bd-badge', 'bd-badge--' . $status->tone()]) }}>{{ $status->label() }}</span>
