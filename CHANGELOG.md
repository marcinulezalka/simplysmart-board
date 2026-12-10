# Changelog

Format: [Keep a Changelog](https://keepachangelog.com/pl/1.1.0/), wersje: [SemVer](https://semver.org/lang/pl/).

## [Unreleased]

### Dodane

- Szkielet paczki (etap 0): strefa zespołu `board` na mechanizmie stref polygon (`BOARD_SLUG`), logowanie kodem
  z e-maila i PIN-em (ekrany polygonu do etapu 1), komenda `board:account:create`, role `owner`, `manager`,
  `developer`, `support` z uprawnieniami w pliku instalacji, pulpit zastępczy, testy integracyjne strefy.
- Motyw Fluent 2 strefy (etap 1): tokeny jasny i ciemny z design systemu Fluent 2, tryby WCAG (AA) i WCAG duży kontrast
  (AAA), skalowanie tekstu, krój Selawik (OFL) jako zamiennik Segoe UI, ikony Fluent UI składane na serwerze
  (`Enums\Icon`, `<x-board::icon>`), własne ekrany logowania kodem, PIN-u, resetu PIN-u i blokady ekranu, powłoka
  aplikacji z paskiem bocznym (`Navigation\BoardNavigation`), navbarem i pulpitem z kafelkami sekcji.
- Ustawienia godzin pracy (`BOARD_WORK_HOURS_START`, `BOARD_WORK_HOURS_END`, `BOARD_WORK_DAYS`), domyślnego zegara SLA
  (`BOARD_SLA_DEFAULT_CLOCK`) i limitu działania licznika czasu (`BOARD_TIME_MAX_RUNNING_HOURS`).
- Klienci i projekty (etap 2): lista klientów na kontrahentach polygonu z kontaktem głównym, liczbą projektów
  i wyszukiwaniem, dodawanie klienta z osobą kontaktową; projekty z kodem unikalnym w organizacji, klientem, etapem
  (słownik z seedera `ProjectStageSeeder`), opiekunem, zespołem, terminami, budżetem i stawką, „Zapisz szkic”,
  filtr stanu, widok projektu z kamieniami milowymi i notatkami. Nowe tabele `board_project_stages`, `board_projects`,
  `board_project_members`, `board_milestones`, `board_project_notes` (z historią); uprawnienia tras `clients.*`
  i `projects.*`.
