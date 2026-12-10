{{-- Landing na wejściu do strefy `board` (Http\Controllers\LandingController — `/` przy pustym BOARD_SLUG): nazwa firmy
(APP_NAME) i opis ($tagline), karta wejścia do portalu klienta ($portalRoute — strefa `board_client`), dyskretny link
logowania zespołu ($teamRoute) i stopka z opublikowanymi dokumentami prawnymi polygonu ($legalDocuments). Teksty:
lang `board::landing.*`. --}}
@extends('board::layouts.document')

@section('body')
    <div class="bd-landing">
        <header class="bd-landing__header">
            <span class="bd-landing__brand">{{ config('app.name') }}</span>
            <a class="bd-landing__team" href="{{ route($teamRoute) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Lock" />{{ text('board::landing.team_action') }}</a>
        </header>
        <main class="bd-landing__main">
            <section class="bd-landing__hero" aria-labelledby="bd-landing-title">
                <h1 class="bd-landing__title" id="bd-landing-title">{{ config('app.name') }}</h1>
                <p class="bd-landing__tagline">{{ $tagline }}</p>
            </section>
            <section class="bd-landing__card" aria-labelledby="bd-landing-portal">
                <x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Tickets" class="bd-landing__card-icon" />
                <h2 class="bd-landing__card-title" id="bd-landing-portal">{{ text('board::landing.portal_title') }}</h2>
                <p class="bd-landing__card-text">{{ text('board::landing.portal_text') }}</p>
                <a class="bd-btn bd-btn--primary bd-btn--large" href="{{ route($portalRoute) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::SignIn" />{{ text('board::landing.portal_action') }}</a>
            </section>
        </main>
        <footer class="bd-landing__footer">
            <p>{{ text('board::landing.copyright', ['year' => date('Y'), 'name' => config('app.name')]) }}</p>
            @if ($legalDocuments !== [])
                <nav aria-label="{{ text('board::landing.legal') }}">
                    <ul class="bd-landing__legal">
                        @foreach ($legalDocuments as $document)
                            <li><a href="{{ route('polygon.legal.show', ['document' => $document->value]) }}">{{ $document->label() }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </footer>
    </div>
@endsection
