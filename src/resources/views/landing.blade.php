{{-- Landing sprzedażowy na wejściu do strefy `board` (Http\Controllers\LandingController — `/` przy pustym BOARD_SLUG):
nagłówek z kotwicami sekcji ($nav), wejściem do portalu klienta ($portalRoute) i kontaktem ($demoUrl); sekcje problemów,
usług i kroków współpracy (Landing\LandingContent), cennik tokenów ($offer — Landing\LandingOffer, „Zamów” przez $orderUrl),
FAQ, wezwanie do kontaktu i stopka z logowaniem zespołu ($teamRoute) i dokumentami prawnymi polygonu ($legalDocuments).
Nazwa firmy z APP_NAME, opis pod nagłówkiem — $tagline. Teksty: lang `board::landing.*`. --}}
@extends('board::layouts.document')

@section('robots', 'index, follow')

@push('head')
    <meta name="description" content="{{ text('board::landing.meta_description', ['name' => config('app.name')]) }}">
@endpush

@section('body')
    <div class="bd-landing">
        <header class="bd-landing__header">
            <a class="bd-landing__brand" href="#top">{{ config('app.name') }}</a>
            <nav class="bd-landing__nav" aria-label="{{ text('board::landing.nav.label') }}">
                @foreach ($nav as $key => $anchor)
                    <a href="#{{ $anchor }}">{{ text('board::landing.nav.' . $key) }}</a>
                @endforeach
            </nav>
            <div class="bd-landing__actions">
                <a class="bd-btn bd-btn--subtle" href="{{ route($portalRoute) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::SignIn" />{{ text('board::landing.portal_action') }}</a>
                <a class="bd-btn bd-btn--primary" href="{{ $demoUrl }}">{{ text('board::landing.contact.demo') }}</a>
            </div>
        </header>

        <main id="top">
            <section class="bd-landing__hero" aria-labelledby="bd-landing-title">
                <div class="bd-landing__container">
                    <span class="bd-badge bd-badge--brand">{{ text('board::landing.hero.badge') }}</span>
                    <h1 class="bd-landing__title" id="bd-landing-title">{{ text('board::landing.hero.title') }}</h1>
                    <p class="bd-landing__lead">{{ $tagline }}</p>
                    <div class="bd-landing__buttons">
                        <a class="bd-btn bd-btn--primary bd-btn--large" href="{{ $demoUrl }}">{{ text('board::landing.contact.demo') }}<x-board::icon :icon="\Simplysmart\Board\Enums\Icon::ArrowRight" /></a>
                        <a class="bd-btn bd-btn--large" href="#cennik">{{ text('board::landing.hero.secondary') }}</a>
                    </div>
                </div>
            </section>

            <section class="bd-landing__section" aria-labelledby="bd-landing-problems">
                <div class="bd-landing__container">
                    <h2 class="bd-landing__heading" id="bd-landing-problems">{{ text('board::landing.problems.title') }}</h2>
                    <p class="bd-landing__intro">{{ text('board::landing.problems.lead') }}</p>
                    <ul class="bd-landing__cards">
                        @foreach ($problems as $key => $icon)
                            <li class="bd-landing__card">
                                <x-board::icon :icon="$icon" class="bd-landing__card-icon bd-landing__card-icon--alert" />
                                <h3 class="bd-landing__card-title">{{ text('board::landing.problems.' . $key . '.title') }}</h3>
                                <p class="bd-landing__card-text">{{ text('board::landing.problems.' . $key . '.text') }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section class="bd-landing__section bd-landing__section--alt" id="uslugi" aria-labelledby="bd-landing-services">
                <div class="bd-landing__container">
                    <p class="bd-landing__eyebrow">{{ text('board::landing.services.eyebrow') }}</p>
                    <h2 class="bd-landing__heading" id="bd-landing-services">{{ text('board::landing.services.title') }}</h2>
                    <p class="bd-landing__intro">{{ text('board::landing.services.lead') }}</p>
                    <ol class="bd-landing__cards">
                        @foreach ($services as $key => $icon)
                            <li class="bd-landing__card">
                                <x-board::icon :icon="$icon" class="bd-landing__card-icon" />
                                <h3 class="bd-landing__card-title">{{ text('board::landing.services.' . $key . '.title') }}</h3>
                                <p class="bd-landing__card-text">{{ text('board::landing.services.' . $key . '.text') }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            <section class="bd-landing__section" aria-labelledby="bd-landing-steps">
                <div class="bd-landing__container">
                    <h2 class="bd-landing__heading" id="bd-landing-steps">{{ text('board::landing.steps.title') }}</h2>
                    <p class="bd-landing__intro">{{ text('board::landing.steps.lead') }}</p>
                    <ol class="bd-landing__steps">
                        @foreach ($steps as $key)
                            <li class="bd-landing__step">
                                <h3 class="bd-landing__card-title">{{ text('board::landing.steps.' . $key . '.title') }}</h3>
                                <p class="bd-landing__card-text">{{ text('board::landing.steps.' . $key . '.text') }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            <section class="bd-landing__section bd-landing__section--alt" id="cennik" aria-labelledby="bd-landing-pricing">
                <div class="bd-landing__container">
                    <p class="bd-landing__eyebrow">{{ text('board::landing.pricing.eyebrow') }}</p>
                    <h2 class="bd-landing__heading" id="bd-landing-pricing">{{ text('board::landing.pricing.title') }}</h2>
                    <p class="bd-landing__intro">{{ text('board::landing.pricing.lead', ['rate' => local_money($offer->hourlyRate())]) }}</p>
                    <ul class="bd-landing__plans">
                        @foreach ($offer->plans() as $plan)
                            <li @class(['bd-landing__plan', 'bd-landing__plan--featured' => $plan->featured])>
                                <p class="bd-landing__plan-label">{{ text('board::landing.pricing.package') }}
                                    @if ($plan->featured)
                                        <span class="bd-badge bd-badge--brand">{{ text('board::landing.pricing.featured') }}</span>
                                    @endif
                                </p>
                                <h3 class="bd-landing__plan-name">{{ text('board::landing.plans.' . $plan->key . '.name') }}</h3>
                                <p class="bd-landing__card-text">{{ text('board::landing.plans.' . $plan->key . '.text') }}</p>
                                <p class="bd-landing__price">{{ local_money($plan->netPrice()) }} <small>{{ text('board::landing.pricing.net') }}</small></p>
                                <ul class="bd-landing__features">
                                    <li><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Check" />{{ text('board::landing.pricing.tokens', ['tokens' => local_number($plan->tokens), 'hours' => local_number($plan->hours())]) }}</li>
                                    <li><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Check" />{{ text('board::landing.pricing.token_price', ['price' => local_money($offer->tokenPrice())]) }}</li>
                                    <li><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Check" />{{ text('board::landing.plans.' . $plan->key . '.feature') }}</li>
                                </ul>
                                <a @class(['bd-btn bd-btn--large bd-btn--block', 'bd-btn--primary' => $plan->featured]) href="{{ $orderUrl($plan->key) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Cart" />{{ text('board::landing.pricing.order') }}</a>
                            </li>
                        @endforeach
                        <li class="bd-landing__plan">
                            <p class="bd-landing__plan-label">{{ text('board::landing.pricing.package') }}</p>
                            <h3 class="bd-landing__plan-name">{{ text('board::landing.plans.business.name') }}</h3>
                            <p class="bd-landing__card-text">{{ text('board::landing.plans.business.text') }}</p>
                            <p class="bd-landing__price bd-landing__price--quote">{{ text('board::landing.plans.business.price') }}</p>
                            <ul class="bd-landing__features">
                                <li><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Check" />{{ text('board::landing.plans.business.scope') }}</li>
                                <li><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Check" />{{ text('board::landing.plans.business.sla') }}</li>
                            </ul>
                            <a class="bd-btn bd-btn--large bd-btn--block" href="{{ $demoUrl }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Calendar" />{{ text('board::landing.contact.demo') }}</a>
                        </li>
                    </ul>
                    <p class="bd-landing__note">{{ text('board::landing.pricing.vat') }}</p>
                    @if (($comparison = $offer->comparison()) !== null)
                        <p class="bd-landing__note">{{ text('board::landing.pricing.comparison', ['cost' => local_money($comparison['cost']), 'tokens' => local_number($comparison['tokens'])]) }}</p>
                    @endif
                </div>
            </section>

            <section class="bd-landing__section" id="faq" aria-labelledby="bd-landing-faq">
                <div class="bd-landing__container bd-landing__container--narrow">
                    <h2 class="bd-landing__heading" id="bd-landing-faq">{{ text('board::landing.faq.title') }}</h2>
                    <div class="bd-landing__faq">
                        @foreach ($faq as $key)
                            <details class="bd-landing__question">
                                <summary>{{ text('board::landing.faq.' . $key . '.question') }}<x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Chevron" /></summary>
                                <p>{{ text('board::landing.faq.' . $key . '.answer') }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="bd-landing__section bd-landing__section--cta" aria-labelledby="bd-landing-cta">
                <div class="bd-landing__container bd-landing__container--narrow">
                    <h2 class="bd-landing__heading" id="bd-landing-cta">{{ text('board::landing.cta.title') }}</h2>
                    <p class="bd-landing__intro">{{ text('board::landing.cta.text') }}</p>
                    <div class="bd-landing__buttons">
                        <a class="bd-btn bd-btn--primary bd-btn--large" href="{{ $demoUrl }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Calendar" />{{ text('board::landing.contact.demo') }}</a>
                        <a class="bd-btn bd-btn--large" href="{{ route($portalRoute) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Tickets" />{{ text('board::landing.portal_action') }}</a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="bd-landing__footer">
            <div>
                <p class="bd-landing__brand">{{ config('app.name') }}</p>
                <p>{{ text('board::landing.copyright', ['year' => date('Y'), 'name' => config('app.name')]) }}. {{ text('board::landing.footer') }}</p>
            </div>
            <nav aria-label="{{ text('board::landing.legal') }}">
                <ul class="bd-landing__legal">
                    @foreach ($legalDocuments as $document)
                        <li><a href="{{ route('polygon.legal.show', ['document' => $document->value]) }}">{{ $document->label() }}</a></li>
                    @endforeach
                    <li><a class="bd-landing__team" href="{{ route($teamRoute) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Lock" />{{ text('board::landing.team_action') }}</a></li>
                </ul>
            </nav>
        </footer>
    </div>
@endsection
