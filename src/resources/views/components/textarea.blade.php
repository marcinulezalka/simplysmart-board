{{-- Pole wielowierszowe ModernGrad z etykietą i błędem pola. Props: $id, $name, $label, $value, $wide (cała szerokość siatki formularza). --}}
@props(['id', 'name', 'label', 'wide' => false, 'value' => null])
@php($fieldError = $errors->first($name))
<div @class(['bd-field', 'bd-form__wide' => $wide])>
    <label class="bd-label" for="{{ $id }}">{{ $label }}</label>
    <textarea {{ $attributes->class(['bd-input', 'bd-textarea'])->merge(['rows' => 4]) }} id="{{ $id }}" name="{{ $name }}" @if ($fieldError !== '') aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>{{ $value }}</textarea>
    @if ($fieldError !== '')
        <span class="bd-hint bd-hint--danger" id="{{ $id }}-error">{{ $fieldError }}</span>
    @endif
</div>
