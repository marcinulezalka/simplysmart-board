{{-- Sekcja „Dług i Cyber” landingu: opis, protokół honeypot, klawisz ctrl i porównanie stanu systemu ($cyber) przed
i po wdrożeniu. Oba stany są w HTML; resources/js/landing.js przełącza [data-lp-cyber] (klawisz ctrl i przyciski
trybu), bez JS widać oba. --}}
<section class="lp-container lp-section" id="dlug-cyber" aria-labelledby="lp-cyber-title">
    <div class="lp-panel lp-cyber" data-lp-cyber="before">
        <div class="lp-cyber__intro">
            <p class="lp-eyebrow">{{ text('board::landing.cyber.eyebrow') }}</p>
            <h2 class="lp-heading" id="lp-cyber-title">{{ text('board::landing.cyber.title') }} <span class="lp-accent">{{ text('board::landing.cyber.title_accent') }}</span></h2>
            <p class="lp-lead">{{ text('board::landing.cyber.lead') }}</p>
            <div class="lp-protocol">
                <p class="lp-protocol__head">
                    <span><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::ShieldCheck" class="lp-icon" />{{ text('board::landing.cyber.protocol') }}</span>
                    <span class="lp-protocol__limit">{{ text('board::landing.cyber.protocol_limit') }}</span>
                </p>
                <p>{{ text('board::landing.cyber.protocol_text') }}</p>
            </div>
            <div class="lp-cyber__key">
                <button type="button" class="lp-key" aria-pressed="false" data-lp-cyber-toggle>
                    <span class="lp-key__label">{{ text('board::landing.cyber.key') }}</span>
                    <span class="lp-key__hint">{{ text('board::landing.cyber.key_hint') }}</span>
                </button>
                <p>{{ text('board::landing.cyber.key_text') }}</p>
            </div>
        </div>
        <div class="lp-cyber__state">
            <div class="lp-cyber__head">
                <div>
                    <p class="lp-cyber__mode">{{ text('board::landing.cyber.mode') }}</p>
                    <p class="lp-cyber__title lp-cyber__title--before" data-lp-state="before">{{ text('board::landing.cyber.before') }}</p>
                    <p class="lp-cyber__title lp-cyber__title--after" data-lp-state="after">{{ text('board::landing.cyber.after') }}</p>
                </div>
                <div class="lp-switch" role="group" aria-label="{{ text('board::landing.cyber.modes') }}">
                    <button type="button" class="lp-switch__option lp-switch__option--before" aria-pressed="true" data-lp-cyber-set="before">{{ text('board::landing.cyber.before_tab') }}</button>
                    <button type="button" class="lp-switch__option lp-switch__option--after" aria-pressed="false" data-lp-cyber-set="after">{{ text('board::landing.cyber.after_tab') }}</button>
                </div>
            </div>
            <dl class="lp-cyber__stats" aria-live="polite">
                @foreach ($cyber as $key)
                    <div>
                        <dt>{{ text('board::landing.cyber.' . $key . '.label') }}</dt>
                        <dd class="lp-cyber__value lp-cyber__value--before" data-lp-state="before">{{ text('board::landing.cyber.' . $key . '.before') }}</dd>
                        <dd class="lp-cyber__value lp-cyber__value--after" data-lp-state="after">{{ text('board::landing.cyber.' . $key . '.after') }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
