{{-- Sekcja „Tokeny i kalkulator” landingu: karty pakietów ($packageCards — stawka i RBH z Landing\RbhPricing, opisy
`board::landing.packages.<poziom>`, przycisk ustawia kwotę w kalkulatorze) i kalkulator RBH ($calculatorSteps — budżet,
stawka, RBH i rekomendowany zakres dla każdego kroku suwaka; resources/js/landing.js tylko podmienia teksty, bez JS
widać wartości startowe), „Dopasuj” otwiera formularz dopasowania. --}}
<section class="lp-container lp-section" id="tokeny-kalkulator" aria-labelledby="lp-pricing-title">
    <div class="lp-section__head">
        <div>
            <p class="lp-eyebrow">{{ text('board::landing.pricing.eyebrow') }}</p>
            <h2 class="lp-heading" id="lp-pricing-title">{{ text('board::landing.pricing.title', ['packages' => text('board::landing.amount', ['amount' => $packagesShort])]) }} <span class="lp-accent">{{ text('board::landing.pricing.title_accent') }}</span></h2>
        </div>
        <p class="lp-hint">{{ text('board::landing.pricing.min_rate', ['rate' => $amount($pricing->rateMin())]) }}</p>
    </div>

    <ul class="lp-packages">
        @foreach ($packageCards as $card)
            <li @class(['lp-panel lp-package', 'lp-package--featured' => $card['featured']])>
                <div class="lp-package__head">
                    <p class="lp-package__label">{{ text('board::landing.pricing.package', ['number' => $card['number']]) }}@if (text('board::landing.packages.' . $card['tier'] . '.badge') !== '') • {{ text('board::landing.packages.' . $card['tier'] . '.badge') }}@endif</p>
                    <p class="lp-package__price">{{ $amount($card['budget']) }}</p>
                </div>
                <p class="lp-package__rate">
                    {{ text('board::landing.pricing.rate', ['rate' => $amount($card['rate'])]) }}@if ($card['lowest']) {{ text('board::landing.pricing.rate_floor') }}@endif
                    • <strong class="lp-accent">{{ text('board::landing.pricing.hours', ['hours' => $card['hours']]) }}</strong>
                </p>
                <ul class="lp-package__features">
                    @for ($feature = 0; $feature < \Simplysmart\Board\Landing\LandingContent::PACKAGE_FEATURES; $feature++)
                        <li>{{ text('board::landing.packages.' . $card['tier'] . '.features.' . $feature, ['rate' => $amount($pricing->rateMin())]) }}</li>
                    @endfor
                </ul>
                <button type="button" @class(['lp-btn lp-btn--block', 'lp-btn--primary' => $card['featured'], 'lp-btn--ghost' => ! $card['featured']]) data-lp-package="{{ $card['budget'] }}">{{ text('board::landing.pricing.preset', ['budget' => $amount($card['budget'])]) }}</button>
            </li>
        @endforeach
    </ul>

    @if ($calculatorSteps !== [])
        @php($start = $calculatorSteps[$calculatorStart] ?? reset($calculatorSteps))
        <div class="lp-panel lp-calculator" data-lp-calculator data-lp-steps="{{ json_encode($calculatorSteps, JSON_THROW_ON_ERROR) }}">
            <div class="lp-calculator__input">
                <div class="lp-calculator__top">
                    <label class="lp-eyebrow" for="lp-budget">{{ text('board::landing.calculator.title') }}</label>
                    <output class="lp-calculator__budget" for="lp-budget" data-lp-out="budget">{{ $start['budget'] }}</output>
                </div>
                <input class="lp-range" id="lp-budget" type="range" min="{{ $pricing->minBudget() }}" max="{{ $pricing->calculatorMax() }}" step="{{ $pricing->step() }}" value="{{ $calculatorStart }}" aria-describedby="lp-calculator-lead" data-lp-budget>
                <ul class="lp-calculator__ticks" aria-hidden="true">
                    @foreach ([...$packages, $pricing->calculatorMax()] as $tick)
                        @if ($loop->last && $tick === $pricing->maxBudget())
                            @continue
                        @endif
                        <li>{{ $amount($tick) }}@if ($tick === $pricing->maxBudget()) ({{ $amount($pricing->rateMin()) }}/RBH)@endif</li>
                    @endforeach
                </ul>
                <p class="lp-calculator__lead" id="lp-calculator-lead">{{ text('board::landing.calculator.lead', ['rate' => $amount($pricing->rateMin())]) }}</p>
            </div>
            <div class="lp-calculator__result">
                <div class="lp-tile">
                    <p class="lp-tile__label">{{ text('board::landing.calculator.rate') }}</p>
                    <p class="lp-tile__value lp-accent" data-lp-out="rate">{{ $start['rate'] }}</p>
                    <p class="lp-tile__note">{{ text('board::landing.calculator.floor', ['rate' => $amount($pricing->rateMin())]) }}</p>
                </div>
                <div class="lp-tile">
                    <p class="lp-tile__label">{{ text('board::landing.calculator.hours') }}</p>
                    <p class="lp-tile__value" data-lp-out="hours">{{ $start['hours'] }}</p>
                    <p class="lp-tile__note">{{ text('board::landing.calculator.hours_note') }}</p>
                </div>
                <div class="lp-tile lp-tile--wide">
                    <div>
                        <p class="lp-tile__label lp-accent">{{ text('board::landing.calculator.scope') }}</p>
                        <p class="lp-tile__scope" data-lp-out="scope">{{ $start['scope'] }}</p>
                    </div>
                    <a class="lp-btn lp-btn--primary" href="#{{ $matchAnchor }}" data-lp-match>{{ text('board::landing.calculator.match') }}</a>
                </div>
            </div>
        </div>
        <p class="lp-hint">{{ text('board::landing.calculator.vat') }}</p>
    @endif
</section>
