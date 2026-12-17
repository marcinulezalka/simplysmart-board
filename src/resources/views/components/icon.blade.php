{{-- Ikona Fluent UI (Enums\Icon) jako SVG złożone na serwerze (Support\BoardIcons), ozdobna — nazwę czynności niesie
etykieta elementu. Props: $icon (Enums\Icon albo jego wartość), $class (domyślnie `bd-icon`). --}}
@props(['icon', 'class' => 'bd-icon'])
{!! \Simplysmart\Board\Support\BoardIcons::svg($icon instanceof \Simplysmart\Board\Enums\Icon ? $icon : \Simplysmart\Board\Enums\Icon::from($icon), $class) !!}
