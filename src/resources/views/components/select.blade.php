{{-- Lista wyboru ModernGrad z etykietą i błędem pola. Props: $id, $name, $label, $options (wartość => etykieta), $selected, $wide (cała szerokość siatki formularza),
$placeholder (pierwsza pozycja z pustą wartością, gdy podana). --}}
@props(['id', 'name', 'label', 'wide' => false, 'options', 'selected' => null, 'placeholder' => null])
@php($fieldError = $errors->first($name))
<div @class(['bd-field', 'bd-form__wide' => $wide])>
    <label class="bd-label" for="{{ $id }}">{{ $label }}</label>
    <select {{ $attributes->class(['bd-input', 'bd-select']) }} id="{{ $id }}" name="{{ $name }}" @if ($fieldError !== '') aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $value => $optionLabel)
            <option value="{{ $value }}" @selected((string) $selected === (string) $value)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if ($fieldError !== '')
        <span class="bd-hint bd-hint--danger" id="{{ $id }}-error">{{ $fieldError }}</span>
    @endif
</div>
