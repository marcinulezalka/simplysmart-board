{{-- Powłoka strefy `board` w ModernGrad według prototypu (poprawionego): z lewej pasek boczny 264 px — marka (APP_NAME),
sekcje z Navigation\BoardNavigation w grupach „Praca” i „Strefy”, w stopce konto (awatar i nazwa z Panel\PanelScreen
polygonu) i wylogowanie; z prawej navbar 60 px z okruszkami i akcjami (bezpieczeństwo konta) oraz treść ekranu.
Sekcje: `title` (h1, ostatni okruszek i <title>), `lead`, `page-actions` (przyciski obok h1), `actions` (przyciski
w navbarze), `content`. --}}
@extends('board::layouts.document')
@inject('boardNavigation', \Simplysmart\Board\Navigation\BoardNavigation::class)
@inject('boardContext', \Simplysmart\Board\Support\BoardContext::class)
@inject('panelScreen', \Simplysmart\Polygon\Panel\PanelScreen::class)
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($navigation ??= $boardNavigation->groups(request()))
@php($boardAvatar = $panelScreen->avatar())

@push('head')
    @packageAssets('polygon', \Simplysmart\Polygon\FloatingPanel\FloatingPanelAssets::ENTRIES)
@endpush

@section('body')
    <a class="bd-skip-link" href="#bd-content">{{ text('board::layout.skip') }}</a>
    <div class="bd-shell">
        <nav class="bd-sidebar" aria-label="{{ text('board::layout.navigation') }}">
            <a class="bd-sidebar__brand" href="{{ route($zone . '.' . \Simplysmart\Board\Navigation\BoardNavigation::DASHBOARD) }}">{{ config('app.name') }}</a>
            @foreach ($navigation as $group => $items)
                <h2 class="bd-sidebar__group">{{ $group }}</h2>
                <ul class="bd-sidebar__list">
                    @foreach ($items as $section)
                        <li><a class="bd-sidebar__item" href="{{ $section->url }}" @if ($section->current) aria-current="page" @endif><x-board::icon :icon="$section->item->icon" />{{ $section->item->label }}</a></li>
                    @endforeach
                </ul>
            @endforeach
            <div class="bd-sidebar__footer">
                <span class="bd-avatar" aria-hidden="true">{{ $boardAvatar->initials }}</span>
                <span class="bd-account"><span class="bd-account__name">{{ $panelScreen->accountName() }}</span></span>
                <form method="POST" action="{{ route($zone . '.auth.logout') }}">
                    @csrf
                    <button class="bd-btn bd-btn--subtle bd-btn--icon" type="submit" aria-label="{{ text('board::layout.sign_out') }}" title="{{ text('board::layout.sign_out') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::SignOut" /></button>
                </form>
            </div>
        </nav>
        <div class="bd-main">
            <header class="bd-navbar">
                <ol class="bd-breadcrumb" aria-label="{{ text('board::layout.breadcrumb') }}">
                    <li>{{ config('app.name') }}<x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Chevron" class="bd-icon" /></li>
                    <li aria-current="page">@yield('title')</li>
                </ol>
                <div class="bd-navbar__actions">
                    @yield('actions')
                    <a class="bd-btn bd-btn--subtle bd-btn--icon" href="{{ route($zone . '.account.security') }}" aria-label="{{ text('account.security_title') }}" title="{{ text('account.security_title') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Key" /></a>
                </div>
            </header>
            <main class="bd-content" id="bd-content" tabindex="-1">
                <div class="bd-page-header">
                    <h1 class="bd-page-title">@yield('title')</h1>
                    @hasSection('page-actions')
                        <div class="bd-page-header__actions">@yield('page-actions')</div>
                    @endif
                </div>
                @hasSection('lead')
                    <p class="bd-lead">@yield('lead')</p>
                @endif
                <x-board::messages />
                @yield('content')
            </main>
        </div>
    </div>
    @if ($boardContext->organizationOrNull() !== null && $boardContext->can(\Simplysmart\Board\Enums\BoardPermission::TimeTrack))
        @include('board::time._panel')
    @endif
@endsection
