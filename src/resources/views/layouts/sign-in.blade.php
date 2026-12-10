{{-- Obszar logowania strefy `board` w Fluent 2 (logowanie, kod, PIN, reset PIN-u, blokada ekranu): karta 420 px na środku
strony z marką (APP_NAME), tytułem, wstępem, komunikatami i formularzem. Sekcje: `title`, `intro`, `error-fields`
(pola z błędem przy sobie, `email,code`), `panel`. --}}
@extends('board::layouts.document')

@section('body')
    <main class="bd-sign-in">
        <div class="bd-sign-in__card">
            <div class="bd-sign-in__brand"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Lock" />{{ config('app.name') }}</div>
            <div>
                <h1 class="bd-sign-in__title">@yield('title')</h1>
                @hasSection('intro')
                    <p class="bd-sign-in__intro">@yield('intro')</p>
                @endif
            </div>
            <x-board::messages :fields="explode(',', str_replace(' ', '', $__env->yieldContent('error-fields')))" />
            @yield('panel')
        </div>
    </main>
@endsection
