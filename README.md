# simplysmart/board

Zarządzanie pracą zespołu na rdzeniu `simplysmart/polygon`: projekty klientów, zgłoszenia z SLA, czas pracy, sejf haseł
i integracja poczty (strefa `board`). Wygląd: Fluent 2 (tokeny jasny/ciemny i dwa tryby WCAG, krój Segoe UI
z zamiennikiem Selawik, ikony Fluent UI), układ: pasek boczny 264 px, navbar 60 px, treść.

Paczka Composer: `simplysmart/board`, namespace `Simplysmart\Board\`. Stan: **etap 4** (strefa, logowanie i powłoka
aplikacji w Fluent 2, klienci, projekty, zgłoszenia i SLA, czas pracy). Plan etapów: [docs/README.md](docs/README.md).

## Instalacja w projekcie

Projekt ma repozytorium `path` `../packages/*/*` (symlink), więc wystarczy:

```bash
composer require simplysmart/board:@dev
php artisan migrate          # tabele strefy board
php artisan polygon:install  # role i uprawnienia z src/database/install/board.json
npm run build                # motyw Fluent 2 (src/public/build/, commitowany)
php artisan polygon:assets   # public/vendor/board
php artisan board:account:create anna@example.com "Anna Kowalska" --role=owner
```

## Ustawienia (`.env`)

| Klucz | Domyślnie | Znaczenie |
| --- | --- | --- |
| `BOARD_SLUG` | `board` | segment URL strefy; pusty (`BOARD_SLUG=`) — strefa w katalogu głównym domeny |
| `BOARD_WORK_HOURS_START` / `_END` | `08:00` / `16:00` | godziny pracy zespołu (SLA w trybie godzin pracy, etap 3) |
| `BOARD_WORK_DAYS` | `1,2,3,4,5` | dni pracy, ISO (1 = poniedziałek) |
| `BOARD_SLA_DEFAULT_CLOCK` | `business` | domyślny zegar SLA nowej kolejki: `calendar` (24/7) albo `business` (godziny pracy) |
| `BOARD_TIME_MAX_RUNNING_HOURS` | `10` | po ilu godzinach licznik czasu zatrzymuje się sam (etap 4) |

## Wygląd

- Arkusze: `src/resources/scss/app.scss` (komponenty `.bd-*`), `board/theme.scss` (tokeny Fluent 2 `--bd-*`, jasny
  i ciemny, `auto` według systemu), `board/wcag/theme.scss` (AA) i `board/wcag-contrast/theme.scss` (AAA, także `auto`
  przy `prefers-contrast: more`); wejścia: `Support\BoardAssets`.
- Krój: Segoe UI z systemu, inaczej Selawik (OFL, `src/resources/fonts/selawik/LICENSE.txt`) hostowany w paczce.
- Ikony: Fluent UI System Icons (MIT) z wycinka `src/resources/icons/fluent.json`, składane na serwerze
  (`<x-board::icon :icon="Icon::Home" />`, `Enums\Icon`, `Support\BoardIcons`). Nowa ikona: przypadek enuma, potem
  `php artisan polygon:icons:subset vendor/simplysmart/board/src/resources/icons fluent:<każda ikona enuma>`.
- Layouty: `board::layouts.sign-in` (ekrany logowania i blokady), `board::layouts.app` (pasek boczny z
  `Navigation\BoardNavigation`, navbar z okruszkami, treść). Sekcja paska bocznego pojawia się, gdy istnieje jej trasa.

## Dane

| Tabela | Model | Zawartość |
| --- | --- | --- |
| `board_project_stages` | `Models\ProjectStage` | słownik etapów (seeder `ProjectStageSeeder`, `json_i18n`) |
| `board_projects` | `Models\Project` | projekt organizacji: kod unikalny w organizacji, klient (`contractors` polygonu), etap, opiekun, terminy, budżet i stawka w groszach, stan `Enums\ProjectStatus` |
| `board_project_members` | `Models\ProjectMember` | zespół projektu (tabela łącząca) |
| `board_milestones` | `Models\Milestone` | kamienie milowe z chwilą ukończenia |
| `board_project_notes` | `Models\ProjectNote` | notatki z autorem |
| `board_queues` | `Models\TicketQueue` | kolejki zgłoszeń organizacji: źródło, SLA odpowiedzi i rozwiązania w minutach, zegar `Enums\SlaClock` |
| `board_tickets` | `Models\Ticket` | zgłoszenie: numer w organizacji (ZG-n), klient, projekt, kolejka, priorytet, przypisany, e-mail zgłaszającego, termin SLA, stan `Enums\TicketStatus` |
| `board_time_tasks` | `Models\TimeTask` | zadanie dnia: konto, projekt, `work_date`, tytuł i tytuł znormalizowany (unikalne z kontem, projektem i dniem) |
| `board_time_segments` | `Models\TimeSegment` | segment zadania: początek, koniec (null — trwa) |
| `board_ticket_messages` | `Models\TicketMessage` | wątek: kierunek (zgłaszający, odpowiedź, notatka), autor albo nadawca, `message_id` maila (unikalny), chwila wysłania |

Termin SLA (`Tickets\SlaCalendar`): start plus czas rozwiązania kolejki; godziny kalendarzowe biegną całą dobę,
godziny pracy tylko w `BOARD_WORK_HOURS_*` w dni `BOARD_WORK_DAYS` strefy `APP_TIMEZONE`, bez dni wolnych kraju
aplikacji (`HolidaysIn` polygonu). Zmiana czasu kolejki nie przelicza otwartych zgłoszeń. Odpowiedź
(`Tickets\TicketReplies`) zapisuje się w wątku zawsze, a mailem idzie przez skrzynkę „noreply” organizacji, gdy ją ma.

Czas pracy (`Time\TimeTracker`, reguła w `Time\TimeClock`): jeden trwający segment na konto, dzień pracy w strefie
`APP_TIMEZONE`, trwający segment kończy się przy odczycie licznika o północy albo po `BOARD_TIME_MAX_RUNNING_HOURS`
(co pierwsze), więc zapomniany licznik nie nalicza godzin bez cronu.

Klient to kontrahent polygonu (bez własnej tabeli). Zapis: `Projects\SaveProject`, `Projects\ProjectMilestones`,
`Projects\AddProjectNote`; odczyt: `Queries\ProjectList`, `Queries\TeamAccounts`. Testy ekranów dziedziczą
`Tests\Integration\BoardTestCase` (projekt mapuje `Simplysmart\Board\Tests\` w `autoload-dev`).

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
