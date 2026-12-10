{{-- Landing welcon na wejściu do strefy `board` (Http\Controllers\LandingController — `/` przy pustym BOARD_SLUG), ciemny
motyw z layoutu `board::layouts.landing`: nagłówek z kotwicami ($nav), „Zaloguj” do portalu klienta ($portalRoute)
i formularzem dopasowania; hero z kapsułą faz ($phases — przełączane przez resources/js/landing.js, bez JS pierwsza faza)
i metrykami; schemat przepływu ($flow, wybór etapu pokazuje opis); porównanie długu technologicznego i bezpieczeństwa
($cyber, `board::landing.cyber` — przełącznik przed/po); pakiety i kalkulator RBH (`board::landing.pricing`: $packageCards,
$calculatorSteps — tabela z serwera, JS tylko podmienia teksty); partnerzy ($partners); wejście do formularza; stopka
z dokumentami prawnymi ($legalDocuments), ustawieniami cookies (zgoda polygonu, `board::landing.consent`) i logowaniem
zespołu ($teamRoute). Formularz
dopasowania (`board::landing.match`) to <dialog id="dopasowanie">: z JS modal, bez JS widoczny przez :target. Teksty:
lang `board::landing.*`. --}}
@extends('board::layouts.landing')

@section('title', text('board::landing.title'))
@section('description', text('board::landing.meta_description', ['name' => config('app.name')]))

@php
    $brand = mb_strtolower((string) config('app.name'));
    $phaseKeys = array_keys($phases);
    $phaseText = static fn(string $key): string => text('board::landing.core.phase', ['number' => sprintf('%02d', (int) array_search($key, $phaseKeys, true) + 1), 'name' => text('board::landing.phases.' . $key . '.name')]);
    $matchHref = '#' . $matchAnchor;
@endphp

@section('body')
    <div class="lp" id="top">
        <div class="lp-radar" aria-hidden="true"></div>

        <header class="lp-header">
            <div class="lp-container lp-header__bar">
                <a class="lp-logo" href="#top" aria-label="{{ text('board::landing.home', ['name' => config('app.name')]) }}">
                    @include('board::landing.logo', ['class' => 'lp-logo__mark'])
                    <span>{{ $brand }}</span>
                </a>
                <nav class="lp-nav" id="lp-nav" aria-label="{{ text('board::landing.nav.label') }}">
                    @foreach ($nav as $key => $anchor)
                        <a href="#{{ $anchor }}">{{ text('board::landing.nav.' . $key) }}</a>
                    @endforeach
                </nav>
                <div class="lp-header__actions">
                    <a class="lp-btn lp-btn--ghost" href="{{ route($portalRoute) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::SignIn" class="lp-icon lp-icon--accent" />{{ text('board::landing.login') }}</a>
                    <a class="lp-btn lp-btn--primary lp-header__match" href="{{ $matchHref }}" data-lp-match>{{ text('board::landing.match_action') }}<x-board::icon :icon="\Simplysmart\Board\Enums\Icon::ArrowRight" class="lp-icon" /></a>
                    <button class="lp-btn lp-btn--ghost lp-menu" type="button" aria-controls="lp-nav" aria-expanded="false" data-lp-menu>
                        <x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Menu" class="lp-icon" /><span class="lp-visually-hidden">{{ text('board::landing.menu') }}</span>
                    </button>
                </div>
            </div>
        </header>

        <main>
            <section class="lp-container lp-hero" aria-labelledby="lp-hero-title">
                <div class="lp-hero__text">
                    <p class="lp-ribbon"><span>{{ text('board::landing.hero.ribbon') }}</span><span class="lp-ribbon__sla">{{ text('board::landing.hero.sla') }}</span></p>
                    <h1 class="lp-title" id="lp-hero-title">
                        <span>{{ text('board::landing.hero.title') }}</span>
                        <span class="lp-accent">{{ text('board::landing.hero.title_accent') }}</span>
                    </h1>
                    <p class="lp-lead">{{ $tagline !== '' ? $tagline : text('board::landing.hero.lead', ['packages' => $packagesText]) }}</p>
                    <div class="lp-buttons">
                        <a class="lp-btn lp-btn--primary lp-btn--large" href="{{ $matchHref }}" data-lp-match>{{ text('board::landing.match_action') }}<x-board::icon :icon="\Simplysmart\Board\Enums\Icon::ArrowRight" class="lp-icon" /></a>
                        <a class="lp-btn lp-btn--ghost lp-btn--large" href="#tokeny-kalkulator"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Calculator" class="lp-icon lp-icon--accent" />{{ text('board::landing.hero.calculator') }}</a>
                    </div>
                    <dl class="lp-metrics">
                        @foreach ($metrics as $key)
                            <div>
                                <dt>{{ text('board::landing.metrics.' . $key . '.label') }}</dt>
                                <dd @class(['lp-accent' => $key === 'reaction'])>{{ text('board::landing.metrics.' . $key . '.value', ['rate' => $amount($pricing->rateMin())]) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="lp-core" data-lp-core>
                    <div class="lp-core__head">
                        <h2 class="lp-core__title">{{ text('board::landing.core.title', ['name' => config('app.name')]) }}</h2>
                        <span class="lp-core__badge" data-lp-phase-label aria-live="polite">{{ $phaseText($phaseKeys[0]) }}</span>
                    </div>
                    <svg class="lp-core__art" viewBox="0 0 320 280" fill="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="lp-liquid" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#d9ff4d" />
                                <stop offset="100%" stop-color="#8cc400" />
                            </linearGradient>
                            <linearGradient id="lp-glass" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="rgba(255,255,255,0.10)" />
                                <stop offset="100%" stop-color="rgba(255,255,255,0.02)" />
                            </linearGradient>
                            <clipPath id="lp-pill">
                                <rect x="112" y="20" width="96" height="240" rx="48" />
                            </clipPath>
                        </defs>
                        <ellipse cx="160" cy="150" rx="128" ry="38" transform="rotate(12 160 150)" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" />
                        <ellipse cx="160" cy="150" rx="126" ry="36" transform="rotate(-16 160 150)" stroke="rgba(184,230,0,0.5)" stroke-width="1.5" stroke-dasharray="6 6" />
                        <rect x="112" y="20" width="96" height="240" rx="48" fill="url(#lp-glass)" />
                        <g clip-path="url(#lp-pill)">
                            <rect class="lp-core__fill" x="112" y="{{ $phases[$phaseKeys[0]] }}" width="96" height="260" fill="url(#lp-liquid)" data-lp-fill />
                            <ellipse class="lp-core__fill" cx="160" cy="{{ $phases[$phaseKeys[0]] }}" rx="48" ry="7" fill="#eeff99" data-lp-cap />
                            <g transform="translate(126 96) scale(0.56)" fill="#0d110f" opacity="0.92">
                                <path d="M10 15C22 5 41 10 49 25L68 62C74 74 68 86 55 89L10 15Z" />
                                <path d="M47 15C59 5 78 10 86 25L105 62C111 74 105 86 92 89L47 15Z" />
                                <path d="M92 26C98 13 111 9 120 15L102 50C94 44 88 35 92 26Z" />
                            </g>
                        </g>
                        <rect x="112" y="20" width="96" height="240" rx="48" stroke="rgba(255,255,255,0.38)" stroke-width="2.5" />
                        <line x1="128" y1="50" x2="128" y2="150" stroke="rgba(255,255,255,0.45)" stroke-width="3" stroke-linecap="round" />
                    </svg>
                    <div class="lp-core__phases" role="group" aria-label="{{ text('board::landing.core.phases_label') }}">
                        @foreach ($phases as $key => $fill)
                            <button type="button" class="lp-core__phase" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-lp-phase="{{ $fill }}" data-lp-phase-text="{{ $phaseText($key) }}" data-lp-phase-debt="{{ text('board::landing.phases.' . $key . '.debt') }}">{{ sprintf('%02d', $loop->iteration) }}. {{ text('board::landing.phases.' . $key . '.name') }}</button>
                        @endforeach
                    </div>
                    <dl class="lp-core__meta">
                        <div>
                            <dt>{{ text('board::landing.core.debt') }}</dt>
                            <dd class="lp-accent" data-lp-phase-debt-value>{{ text('board::landing.phases.' . $phaseKeys[0] . '.debt') }}</dd>
                        </div>
                        <div>
                            <dt>{{ text('board::landing.core.model') }}</dt>
                            <dd>{{ text('board::landing.core.model_value') }}</dd>
                        </div>
                        <div>
                            <dt>{{ text('board::landing.core.budget') }}</dt>
                            <dd>{{ text('board::landing.core.budget_value') }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="lp-container lp-section" id="architektura" aria-labelledby="lp-architecture-title">
                <div class="lp-section__head">
                    <div>
                        <p class="lp-eyebrow">{{ text('board::landing.architecture.eyebrow') }}</p>
                        <h2 class="lp-heading" id="lp-architecture-title">{{ text('board::landing.architecture.title') }} <span class="lp-accent">{{ text('board::landing.architecture.title_accent') }}</span></h2>
                    </div>
                    <p class="lp-caption" data-lp-flow-detail aria-live="polite">{{ text('board::landing.flow.' . $flow[0] . '.detail', ['packages' => $packagesText]) }}</p>
                </div>
                <div class="lp-panel lp-flow">
                    @include('board::landing.flow')
                </div>
                <p class="lp-hint">{{ text('board::landing.architecture.hint') }}</p>
            </section>

            @include('board::landing.cyber')

            @include('board::landing.pricing')

            <section class="lp-container lp-section" id="partnerzy" aria-labelledby="lp-partners-title">
                <div class="lp-panel lp-panel--plain lp-partners">
                    <div class="lp-partners__head">
                        <div>
                            <p class="lp-eyebrow">{{ text('board::landing.partners.eyebrow') }}</p>
                            <h2 class="lp-heading" id="lp-partners-title">{{ text('board::landing.partners.title') }} <span class="lp-accent">{{ text('board::landing.partners.title_accent') }}</span></h2>
                        </div>
                        <p class="lp-partners__lead">{{ text('board::landing.partners.lead') }} <a href="{{ $cooperationUrl }}" target="_blank" rel="noopener noreferrer">simplysmart.pl</a></p>
                    </div>
                    <ul class="lp-partners__list">
                        @foreach ($partners as $key => $url)
                            <li class="lp-partner">
                                <p class="lp-partner__head">
                                    @if ($url !== null)
                                        <a class="lp-partner__name" href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ text('board::landing.partners.' . $key . '.name') }}</a>
                                    @else
                                        <span class="lp-partner__name">{{ text('board::landing.partners.' . $key . '.name') }}</span>
                                    @endif
                                    @if (\Illuminate\Support\Facades\Lang::has('board::landing.partners.' . $key . '.tag'))
                                        <span @class(['lp-partner__tag', 'lp-partner__tag--code' => $key === 'dhosting'])>{{ text('board::landing.partners.' . $key . '.tag') }}</span>
                                    @endif
                                </p>
                                <p class="lp-partner__text">{{ text('board::landing.partners.' . $key . '.text', ['name' => mb_strtolower(parse_url((string) config('app.url'), PHP_URL_HOST) ?: (string) config('app.name')), 'tag' => text('board::landing.partners.' . $key . '.tag')]) }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section class="lp-container lp-section lp-section--narrow" aria-labelledby="lp-access-title">
                <div class="lp-panel lp-access">
                    <div>
                        <p class="lp-eyebrow">{{ text('board::landing.access.eyebrow') }}</p>
                        <h2 class="lp-heading lp-heading--small" id="lp-access-title">{{ text('board::landing.access.title') }} <span class="lp-accent">{{ text('board::landing.access.title_accent') }}</span></h2>
                    </div>
                    <div class="lp-access__text">
                        <p>{{ text('board::landing.access.text') }}</p>
                        <div class="lp-buttons">
                            <a class="lp-btn lp-btn--primary" href="{{ $matchHref }}" data-lp-match>{{ text('board::landing.match_action') }}<x-board::icon :icon="\Simplysmart\Board\Enums\Icon::ArrowRight" class="lp-icon" /></a>
                            <a class="lp-btn lp-btn--ghost" href="{{ route($portalRoute) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::SignIn" class="lp-icon lp-icon--accent" />{{ text('board::landing.login') }}</a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="lp-footer">
            <div class="lp-container lp-footer__bar">
                <p class="lp-footer__brand">{{ $brand }}</p>
                <nav aria-label="{{ text('board::landing.legal') }}">
                    <ul class="lp-footer__links">
                        @foreach ($legalDocuments as $document)
                            <li><a href="{{ route('polygon.legal.show', ['document' => $document->value]) }}">{{ $document->label() }}</a></li>
                        @endforeach
                        <li><button type="button" class="lp-link" data-pg-consent-open hidden><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Cookie" class="lp-icon" />{{ text('board::landing.cookie_settings') }}</button></li>
                        <li><a href="{{ route($teamRoute) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Lock" class="lp-icon" />{{ text('board::landing.team_action') }}</a></li>
                        <li>{{ text('board::landing.copyright', ['year' => date('Y'), 'name' => $brand]) }}</li>
                    </ul>
                </nav>
            </div>
        </footer>

        @include('board::landing.consent')
        @include('board::landing.match')
    </div>
@endsection
