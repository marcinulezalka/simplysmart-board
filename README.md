# simplysmart/board

Zarządzanie pracą zespołu na rdzeniu `simplysmart/polygon`: projekty klientów, zgłoszenia z SLA, czas pracy, sejf haseł
i integracja poczty (strefa `board`). Wygląd: Fluent 2 (od etapu 1).

Paczka Composer: `simplysmart/board`, namespace `Simplysmart\Board\`. Stan: **etap 0** (szkielet strefy, logowanie,
pulpit zastępczy). Plan etapów: [docs/README.md](docs/README.md).

## Instalacja w projekcie

Projekt ma repozytorium `path` `../packages/*/*` (symlink), więc wystarczy:

```bash
composer require simplysmart/board:@dev
php artisan migrate          # tabele strefy board
php artisan polygon:install  # role i uprawnienia z src/database/install/board.json
php artisan board:account:create anna@example.com "Anna Kowalska" --role=owner
```

## Ustawienia (`.env`)

| Klucz | Domyślnie | Znaczenie |
| --- | --- | --- |
| `BOARD_SLUG` | `board` | segment URL strefy; pusty (`BOARD_SLUG=`) — strefa w katalogu głównym domeny |

## Role

`owner` (wszystko), `manager` (project manager: klienci, projekty, czas zespołu, zarządzanie sejfem), `developer`
(projekty, zgłoszenia, własny czas, podgląd sejfu), `support` (zgłoszenia i własny czas). Uprawnienia:
`Enums\BoardPermission`, przypisania: `src/database/install/board.json`.

## Jakość kodu

```bash
composer install   # raz, w katalogu paczki
composer check     # Pint (PER + nagłówek licencji), PHPStan max
# testy z projektu:
php artisan test --compact vendor/simplysmart/board/tests/Integration
```

## Licencja

Simplysmart Restricted Source License 1.0 — © 2026 Marcin Ulezalka.

- [Polski (wiążąca)](LICENSE.md)
- [English (translation)](LICENSE.en.md)

Użytek komercyjny wymaga wpisu w pliku atrybucji projektu — wzór w [THIRD_PARTY.md](THIRD_PARTY.md).
