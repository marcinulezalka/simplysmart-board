{{-- Dokument landingu na wejściu do strefy `board` (widok `board::landing`): zawsze ciemny motyw landingu
(Support\BoardAssets::LANDING — bez arkuszy ModernGrad strefy), indeksowany, z opisem strony. Sekcje: `title`, `description`,
`body`. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta name="description" content="@yield('description')">
    <meta name="color-scheme" content="dark">
    <title>{{ config('app.name') }} — @yield('title')</title>
    @packageAssets('board', \Simplysmart\Board\Support\BoardAssets::LANDING)
</head>
<body class="lp-body">
    @yield('body')
</body>
</html>
