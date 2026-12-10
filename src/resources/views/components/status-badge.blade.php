{{-- Plakietka stanu projektu (Enums\ProjectStatus: etykieta i ton). Props: $status. --}}
@props(['status'])
<span {{ $attributes->class(['bd-badge', 'bd-badge--' . $status->tone()]) }}>{{ $status->label() }}</span>
