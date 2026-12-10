{{-- Komunikat wyniku akcji (Http\StatusMessage polygonu) i błędy walidacji pól spoza $fields (błędy pól z listy stoją
przy polach, components.field). Props: $fields — lista nazw pól wyświetlanych przy sobie. --}}
@props(['fields' => []])
@php($statusMessage = session(\Simplysmart\Polygon\Http\StatusMessage::KEY))
@php($otherErrors = \Illuminate\Support\Arr::flatten(\Illuminate\Support\Arr::except($errors->getBag('default')->getMessages(), $fields)))
@if (is_string($statusMessage))
    <p class="bd-message" role="status"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Success" />{{ $statusMessage }}</p>
@endif
@foreach ($otherErrors as $otherError)
    <p class="bd-message bd-message--danger" role="alert"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Error" />{{ $otherError }}</p>
@endforeach
