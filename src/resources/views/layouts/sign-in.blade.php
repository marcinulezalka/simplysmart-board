{{-- Obszar logowania strefy `board` w ModernGrad (logowanie, kod, PIN, reset PIN-u, blokada ekranu): tło na całą stronę
(resources/backgrounds) i karta 448 px — po lewej na ekranach poziomych, u góry na pionowych — z marką (APP_NAME), tytułem, wstępem, komunikatami i formularzem. Sekcje: `title`, `intro`, `error-fields`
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
