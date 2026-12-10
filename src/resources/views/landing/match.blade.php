{{-- Formularz dopasowania landingu (Landing\MatchForm, Http\Controllers\LandingMatchController) w <dialog id="$matchAnchor">:
resources/js/landing.js otwiera go jako modal z przycisków [data-lp-match], bez JS pokazuje go :target. Dane firmy w polach
tekstowych, liczba użytkowników na suwaku 1–100+, pozostałe odpowiedzi i budżet jako przyciski opcji z ikonami (radio).
Po wysłaniu wraca wynik ($matchResult: werdykt, priorytety, pakiet) albo błędy pól, a dialog otwiera się sam
($matchOpen → data-lp-open). Pole pułapki ukryte przed ludźmi i czytnikami. --}}
@php
    $old = static fn(string $field): string => is_scalar(old($field)) ? (string) old($field) : '';
@endphp
<dialog class="lp-dialog" id="{{ $matchAnchor }}" data-lp-match-dialog aria-labelledby="lp-match-title" @if ($matchOpen) data-lp-open @endif>
    <div class="lp-dialog__head">
        <div>
            <p class="lp-eyebrow">{{ text('board::landing.match.eyebrow', ['name' => config('app.name')]) }}</p>
            <h2 class="lp-heading lp-heading--small" id="lp-match-title">{{ text('board::landing.match.title') }} <span class="lp-accent">{{ text('board::landing.match.title_accent') }}</span></h2>
        </div>
        <a class="lp-btn lp-btn--ghost lp-btn--icon" href="#top" data-lp-close><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Close" class="lp-icon" /><span class="lp-visually-hidden">{{ text('board::landing.match.close') }}</span></a>
    </div>

    @if ($matchResult !== null)
        @php($verdict = (string) $matchResult['verdict'])
        <div @class(['lp-result', 'lp-result--' . $verdict]) role="status">
            <p class="lp-result__badge">{{ text('board::landing.match.results.' . $verdict . '.badge') }}</p>
            <p class="lp-result__title">{{ text('board::landing.match.results.' . $verdict . '.title', [
                'budget' => $amount(is_int($matchResult['budget']) ? $matchResult['budget'] : $pricing->minBudget()),
                'hours' => is_int($matchResult['hours']) ? $matchResult['hours'] : 0,
                'rate' => $amount(is_int($matchResult['rate']) ? $matchResult['rate'] : 0),
            ]) }}</p>
            @if ($verdict !== \Simplysmart\Board\Landing\MatchResult::NO_FIT)
                <p>{{ text('board::landing.match.priorities.label') }}: {{ $matchResult['priorities'] === [] ? text('board::landing.match.priorities.default') : implode(', ', array_map(static fn(string $priority): string => text('board::landing.match.priorities.' . $priority), $matchResult['priorities'])) }}.</p>
            @endif
            <p class="lp-hint">{{ text('board::landing.match.results.sent') }}</p>
        </div>
    @endif

    <form class="lp-form" method="post" action="{{ route($matchRoute) }}" novalidate>
        @csrf
        <p class="lp-hint">{{ text('board::landing.match.required') }}</p>
        <div class="lp-form__grid">
            @foreach ($form::TEXT_FIELDS as $field => $required)
                <div class="lp-field">
                    <label class="lp-label" for="lp-{{ $field }}">{{ text('board::landing.match.fields.' . $field) }}@if ($required) *@endif</label>
                    <input class="lp-input" id="lp-{{ $field }}" name="{{ $field }}" type="{{ match ($field) { $form::EMAIL => 'email', $form::PHONE => 'tel', default => 'text' } }}" maxlength="{{ $form::TEXT_MAX }}" value="{{ $old($field) }}" @if ($required) required @endif @error($field) aria-invalid="true" aria-describedby="lp-{{ $field }}-error" @enderror @if ($field === $form::EMAIL) autocomplete="email" @elseif ($field === $form::PHONE) autocomplete="tel" @elseif ($field === $form::COMPANY) autocomplete="organization" @endif>
                    @error($field)<p class="lp-error" id="lp-{{ $field }}-error">{{ $message }}</p>@enderror
                </div>
            @endforeach
            @php($users = (int) ($old($form::USERS) !== '' ? $old($form::USERS) : 10))
            <div class="lp-field lp-field--wide">
                <label class="lp-label" for="lp-users">{{ text('board::landing.match.fields.users') }} *</label>
                <div class="lp-slider" data-lp-users data-lp-users-max="{{ $form::USERS_MAX }}" data-lp-users-label="{{ text('board::landing.match.users_value', ['count' => '#']) }}" data-lp-users-max-label="{{ text('board::landing.match.users_max') }}">
                    <input class="lp-range" id="lp-users" name="{{ $form::USERS }}" type="range" min="{{ $form::USERS_MIN }}" max="{{ $form::USERS_MAX }}" step="1" value="{{ $users }}" @error($form::USERS) aria-invalid="true" aria-describedby="lp-users-error" @enderror>
                    <output class="lp-slider__value" for="lp-users">{{ $users >= $form::USERS_MAX ? text('board::landing.match.users_max') : text('board::landing.match.users_value', ['count' => $users]) }}</output>
                </div>
                @error($form::USERS)<p class="lp-error" id="lp-users-error">{{ $message }}</p>@enderror
            </div>
            @foreach ($form::CHOICES as $field => $options)
                @include('board::landing.options', [
                    'field' => $field,
                    'options' => array_map(static fn(\Simplysmart\Board\Enums\Icon $icon, string $option): array => ['value' => $option, 'icon' => $icon, 'label' => text('board::landing.match.options.' . $field . '.' . $option)], $options, array_keys($options)),
                    'selected' => $old($field) !== '' ? $old($field) : array_key_first($options),
                ])
                @if ($field === $form::SECURITY)
                    @include('board::landing.options', [
                        'field' => $form::BUDGET,
                        'options' => [
                            ['value' => $form::BUDGET_BELOW, 'icon' => $form::BUDGET_ICON, 'label' => text('board::landing.match.budget_below', ['budget' => $amount($pricing->minBudget())])],
                            ...array_map(static fn(int $budget): array => ['value' => (string) $budget, 'icon' => $form::BUDGET_ICON, 'label' => text('board::landing.match.budget_option', ['budget' => $amount($budget), 'hours' => $pricing->hoursFor($budget), 'rate' => $amount($pricing->rateFor($budget))])], $packages),
                        ],
                        'selected' => $old($form::BUDGET) !== '' ? $old($form::BUDGET) : (string) $calculatorStart,
                    ])
                @endif
            @endforeach
            <div class="lp-field lp-field--wide">
                <label class="lp-label" for="lp-data-protection">{{ text('board::landing.match.fields.data_protection') }}</label>
                <textarea class="lp-input" id="lp-data-protection" name="{{ $form::DATA_PROTECTION }}" rows="3" maxlength="{{ $form::LONG_TEXT_MAX }}">{{ $old($form::DATA_PROTECTION) }}</textarea>
                @error($form::DATA_PROTECTION)<p class="lp-error">{{ $message }}</p>@enderror
            </div>
            <div class="lp-trap" aria-hidden="true">
                <label for="lp-trap">{{ text('board::landing.match.trap') }}</label>
                <input id="lp-trap" name="{{ $form::TRAP }}" type="text" tabindex="-1" autocomplete="off">
            </div>
            <div class="lp-field lp-field--wide">
                <label class="lp-check">
                    <input type="checkbox" name="{{ $form::CONSENT }}" value="1" required @checked(old($form::CONSENT)) @error($form::CONSENT) aria-invalid="true" aria-describedby="lp-consent-error" @enderror>
                    <span>{{ text('board::landing.match.consent') }}
                        @if ($privacyPublished)
                            <a href="{{ route('polygon.legal.show', ['document' => \Simplysmart\Polygon\Enums\LegalDocumentType::Privacy->value]) }}" target="_blank">{{ text('board::landing.match.privacy') }}</a>
                        @endif
                    </span>
                </label>
                @error($form::CONSENT)<p class="lp-error" id="lp-consent-error">{{ $message }}</p>@enderror
            </div>
        </div>
        <button class="lp-btn lp-btn--primary lp-btn--large lp-btn--block" type="submit">{{ text('board::landing.match.submit') }}<x-board::icon :icon="\Simplysmart\Board\Enums\Icon::ArrowRight" class="lp-icon" /></button>
    </form>
</dialog>
