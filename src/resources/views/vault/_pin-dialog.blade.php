{{-- Modal PIN-u sejfu (D3): PIN konta przed odsłonięciem wpisu, komunikat błędu i blokady, nota o dzienniku i ukryciu
po :seconds s. Otwiera go przycisk z `data-bd-reveal` (adres odsłonięcia, kopiowania i nazwa wpisu), wysyła
resources/js/board.js JSON-em; bez JS odsłonięcie idzie formularzem strony wpisu. Zmienne: $hideAfter. --}}
@inject('dialogZone', \Simplysmart\Polygon\Contracts\CurrentZone::class)
<dialog class="bd-dialog" data-bd-pin-dialog aria-labelledby="pin-dialog-title">
    <form class="bd-form" method="dialog" data-bd-pin-form>
        <h2 class="bd-card__title" id="pin-dialog-title">{{ text('board::vault.pin.title') }}</h2>
        <p class="bd-table__meta" data-bd-pin-subject></p>
        <x-board::field id="pin-dialog-pin" name="pin" type="password" inputmode="numeric" pattern="[0-9]*" autocomplete="off" :label="text('board::vault.pin.label')" maxlength="{{ $dialogZone->get()->auth()->pinLength->max }}" required />
        <p class="bd-hint bd-hint--danger" data-bd-pin-error role="alert"></p>
        <p class="bd-hint">{{ text('board::vault.pin.note', ['seconds' => $hideAfter]) }}</p>
        <div class="bd-action-bar">
            <button class="bd-btn bd-btn--subtle" type="button" data-bd-pin-cancel>{{ text('board::projects.cancel') }}</button>
            <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Lock" />{{ text('board::vault.show_secret') }}</button>
        </div>
    </form>
</dialog>
