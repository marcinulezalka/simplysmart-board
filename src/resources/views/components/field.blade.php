{{-- Pole formularza ModernGrad: etykieta, pole i błąd walidacji tego pola pod nim (`aria-invalid`, `aria-describedby`).
Props: $id, $name, $label, $wide (cała szerokość siatki formularza); atrybuty przechodzą na <input> (type, autocomplete, inputmode…), `class` dokłada klasy pola. --}}
@props(['id', 'name', 'label', 'wide' => false])
@php($fieldError = $errors->first($name))
<div @class(['bd-field', 'bd-form__wide' => $wide])>
    <label class="bd-label" for="{{ $id }}">{{ $label }}</label>
    <input {{ $attributes->class(['bd-input'])->merge(['type' => 'text']) }} id="{{ $id }}" name="{{ $name }}" @if ($fieldError !== '') aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>
    @if ($fieldError !== '')
        <span class="bd-hint bd-hint--danger" id="{{ $id }}-error">{{ $fieldError }}</span>
    @endif
</div>
