{{-- Pytanie formularza dopasowania jako grupa przycisków opcji z ikonami (radio w <fieldset>, zaznaczona ramką
i akcentem). Props: $field (Landing\MatchForm), $options (lista [value, icon — Enums\Icon, label]), $selected. --}}
<fieldset class="lp-field lp-field--wide lp-fieldset" @error($field) aria-invalid="true" aria-describedby="lp-{{ $field }}-error" @enderror>
    <legend class="lp-label">{{ text('board::landing.match.fields.' . $field) }} *</legend>
    <div class="lp-options">
        @foreach ($options as $option)
            <label class="lp-option">
                <input class="lp-option__input" type="radio" name="{{ $field }}" value="{{ $option['value'] }}" @checked($selected === $option['value']) required>
                <span class="lp-option__box">
                    <x-board::icon :icon="$option['icon']" class="lp-icon lp-option__icon" />
                    <span class="lp-option__name">{{ $option['label'] }}</span>
                </span>
            </label>
        @endforeach
    </div>
    @error($field)<p class="lp-error" id="lp-{{ $field }}-error">{{ $message }}</p>@enderror
</fieldset>
