{{-- Zgoda na pliki cookies landingu na mechanizmie polygonu (resources/js/cookie-consent.js — `initCookieConsent()`
z resources/js/landing.js, ciasteczko Consent\ConsentCookie, rejestr zgód `polygon.consent.record`, Google Consent Mode
v2): pasek przy pierwszej wizycie i okno ustawień z kategoriami (Consent\ConsentCategory), otwierane też przyciskiem
„Ustawienia cookies” w stopce, z odesłaniem do ustawień przeglądarki w polityce cookies ($cookiesPublished). Teksty
polygonu `prelaunch.consent.*`. Bez JS pasek i okno zostają ukryte, więc powstają tylko cookies niezbędne. --}}
@php
    $cookiesUrl = $cookiesPublished ? route('polygon.legal.show', ['document' => \Simplysmart\Polygon\Enums\LegalDocumentType::Cookies->value]) : null;
@endphp
<div data-pg-consent
     data-pg-consent-cookie="{{ \Simplysmart\Polygon\Consent\ConsentCookie::NAME }}"
     data-pg-consent-version="{{ \Simplysmart\Polygon\Consent\ConsentCookie::VERSION }}"
     data-pg-consent-days="{{ \Simplysmart\Polygon\Consent\ConsentCookie::LIFETIME_DAYS }}"
     data-pg-consent-categories="{{ json_encode(\Simplysmart\Polygon\Consent\ConsentCategory::scriptConfig()) }}"
     data-pg-consent-record="{{ route('polygon.consent.record') }}"
     data-pg-consent-token="{{ csrf_token() }}"
     data-pg-consent-saved="{{ text('prelaunch.consent.saved') }}">
    <div class="lp-consent" data-pg-consent-bar hidden role="region" aria-label="{{ text('prelaunch.consent.aria') }}">
        <x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Cookie" class="lp-icon lp-icon--accent lp-consent__icon" />
        <p class="lp-consent__text">{{ text('prelaunch.consent.text') }} @if ($cookiesUrl !== null)<a href="{{ $cookiesUrl }}">{{ text('prelaunch.consent.policy_link') }}</a>@else{{ text('prelaunch.consent.policy_link') }}@endif.</p>
        <div class="lp-consent__actions">
            <button type="button" class="lp-btn lp-btn--ghost" data-pg-consent-open hidden>{{ text('prelaunch.consent.settings') }}</button>
            <button type="button" class="lp-btn lp-btn--ghost" data-pg-consent-reject>{{ text('prelaunch.consent.reject') }}</button>
            <button type="button" class="lp-btn lp-btn--primary" data-pg-consent-accept>{{ text('prelaunch.consent.accept') }}</button>
        </div>
    </div>

    <dialog class="lp-dialog lp-dialog--small" data-pg-consent-dialog aria-labelledby="lp-consent-title" aria-describedby="lp-consent-subtitle">
        <form method="dialog" class="lp-form" data-pg-consent-form>
            <div class="lp-dialog__head">
                <div>
                    <p class="lp-eyebrow" id="lp-consent-subtitle">{{ text('prelaunch.consent.dialog_subtitle') }}</p>
                    <h2 class="lp-heading lp-heading--small" id="lp-consent-title">{{ text('prelaunch.consent.dialog_title') }}</h2>
                </div>
                <button type="button" class="lp-btn lp-btn--ghost lp-btn--icon" data-pg-consent-close><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Close" class="lp-icon" /><span class="lp-visually-hidden">{{ text('prelaunch.consent.close') }}</span></button>
            </div>
            <fieldset class="lp-fieldset">
                <legend class="lp-hint">{{ text('prelaunch.consent.dialog_intro') }}</legend>
                <div class="lp-options lp-options--stack">
                    @foreach (\Simplysmart\Polygon\Consent\ConsentCategory::cases() as $category)
                        <label class="lp-option">
                            <input type="checkbox" class="lp-option__input" value="{{ $category->value }}" data-pg-consent-category @if ($category->isRequired()) checked disabled @endif>
                            <span class="lp-option__box">
                                <x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Check" class="lp-icon lp-option__icon" />
                                <span>
                                    <span class="lp-option__name">{{ $category->label() }}@if ($category->isRequired()) · {{ text('prelaunch.consent.always_on') }}@endif</span>
                                    <span class="lp-option__desc">{{ $category->description() }}</span>
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
            <p class="lp-hint">{{ text('prelaunch.consent.browser_note') }} @if ($cookiesUrl !== null)<a href="{{ $cookiesUrl }}#browser">{{ text('prelaunch.consent.browser_link') }}</a>@else{{ text('prelaunch.consent.browser_link') }}@endif.</p>
            <div class="lp-buttons lp-buttons--end">
                <button type="button" class="lp-btn lp-btn--ghost" data-pg-consent-reject>{{ text('prelaunch.consent.reject_all') }}</button>
                <button type="button" class="lp-btn lp-btn--ghost" data-pg-consent-accept>{{ text('prelaunch.consent.accept_all') }}</button>
                <button type="submit" class="lp-btn lp-btn--primary" data-pg-consent-save>{{ text('prelaunch.consent.save') }}</button>
            </div>
        </form>
    </dialog>

    <p class="lp-visually-hidden" data-pg-consent-status role="status"></p>
</div>
