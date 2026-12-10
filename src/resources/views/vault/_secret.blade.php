{{-- Sekret wpisu: maska, przycisk „Pokaż” (modal PIN-u) i „Kopiuj” (aktywny po odsłonięciu). Odsłonięty sekret (bez JS —
z odpowiedzi na formularz PIN-u) znika po $hideAfter s. Zmienne: $entry, $hideAfter, $revealed (null — zamaskowany). --}}
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
<span class="bd-secret" data-bd-secret-root data-bd-reveal="{{ route($zone . '.vault.reveal', $entry->token) }}" data-bd-copied="{{ route($zone . '.vault.copied', $entry->token) }}" data-bd-subject="{{ $entry->name }} · {{ $entry->project?->name }} ({{ $entry->project?->code }})" data-bd-hide-after="{{ $hideAfter }}">
    <span class="bd-mono bd-secret__value" data-bd-secret @if (($revealed ?? null) !== null) data-bd-revealed @endif>{{ ($revealed ?? null) ?? '••••••••••' }}</span>
    <button class="bd-btn bd-btn--subtle bd-btn--icon" type="button" data-bd-reveal-button aria-label="{{ text('board::vault.show_secret') }}: {{ $entry->name }}" title="{{ text('board::vault.show_secret') }}" @if (($revealed ?? null) !== null) hidden @endif><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Lock" /></button>
    <button class="bd-btn bd-btn--subtle bd-btn--icon" type="button" data-bd-copy-button aria-label="{{ text('board::vault.copy') }}: {{ $entry->name }}" title="{{ text('board::vault.copy') }}" @if (($revealed ?? null) === null) hidden @endif><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Copy" /></button>
</span>
