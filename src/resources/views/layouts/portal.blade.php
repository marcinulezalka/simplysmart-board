{{-- Powłoka portalu klienta (strefa `board_client`) w tym samym ModernGrad co strefa zespołu: pasek boczny z marką
(APP_NAME), nazwą klienta i sekcjami „Zgłoszenia” i „Projekty”, w stopce konto i wylogowanie; navbar z okruszkami
i bezpieczeństwem konta. Sekcje: `title`, `lead`, `page-actions`, `content`. --}}
@extends('board::layouts.document')
@inject('portalContext', \Simplysmart\Board\Portal\PortalContext::class)
@inject('panelScreen', \Simplysmart\Polygon\Panel\PanelScreen::class)
@php($zone = \Simplysmart\Board\Providers\ClientPortalServiceProvider::ZONE)
@php($portalAccess = $portalContext->access())
@php($portalAvatar = $panelScreen->avatar())
@php($portalSections = [
    ['route' => 'dashboard', 'active' => ['dashboard', 'tickets.*'], 'icon' => \Simplysmart\Board\Enums\Icon::Tickets, 'label' => text('board::layout.sections.tickets.label')],
    ['route' => 'projects.index', 'active' => ['projects.*'], 'icon' => \Simplysmart\Board\Enums\Icon::Projects, 'label' => text('board::layout.sections.projects.label')],
])

@section('body')
    <a class="bd-skip-link" href="#bd-content">{{ text('board::layout.skip') }}</a>
    <div class="bd-shell">
        <nav class="bd-sidebar" aria-label="{{ text('board::layout.navigation') }}">
            <a class="bd-sidebar__brand" href="{{ route($zone . '.dashboard') }}">{{ config('app.name') }}</a>
            <h2 class="bd-sidebar__group">{{ $portalAccess->client?->displayName() }}</h2>
            <ul class="bd-sidebar__list">
                @foreach ($portalSections as $section)
                    @php($current = collect($section['active'])->contains(static fn (string $pattern): bool => request()->routeIs($zone . '.' . $pattern)))
                    <li><a class="bd-sidebar__item" href="{{ route($zone . '.' . $section['route']) }}" @if ($current) aria-current="page" @endif><x-board::icon :icon="$section['icon']" />{{ $section['label'] }}</a></li>
                @endforeach
            </ul>
            <div class="bd-sidebar__footer">
                <span class="bd-avatar" aria-hidden="true">{{ $portalAvatar->initials }}</span>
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
                    <li>{{ text('board::portal.title') }}<x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Chevron" class="bd-icon" /></li>
                    <li aria-current="page">@yield('title')</li>
                </ol>
                <div class="bd-navbar__actions">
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
@endsection
