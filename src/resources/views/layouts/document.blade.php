{{-- Dokument HTML strefy `board`: tryb koloru i rozmiar tekstu z preferencji (View\ColorThemePreference,
View\FontSizePreference polygonu) i akcent kolorystyki (Enums\ThemeAccent, BOARD_THEME_ACCENT) na <html>, arkusze
ModernGrad i skrypt paczki (Support\BoardAssets). Sekcje: `title`, `body`, `robots` (domyślnie `noindex` — indeksowany jest tylko landing); stos `head`. Nazwa marki z APP_NAME. --}}
@inject('themePreference', \Simplysmart\Polygon\View\ColorThemePreference::class)
@inject('fontSizePreference', \Simplysmart\Polygon\View\FontSizePreference::class)
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themePreference->current()->value }}" data-font-size="{{ $fontSizePreference->current()->value }}" data-accent="{{ \Simplysmart\Board\Enums\ThemeAccent::configured()->value }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="@yield('robots', 'noindex')">
    <title>@hasSection('title')@yield('title') — @endif{{ config('app.name') }}</title>
    @packageAssets('board', \Simplysmart\Board\Support\BoardAssets::ENTRIES)
    @stack('head')
</head>
<body class="bd-body">
    @yield('body')
</body>
</html>
