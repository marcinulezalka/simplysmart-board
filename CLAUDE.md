# simplysmart/board

Publiczna paczka zarządzania pracą zespołu na mechanizmie stref `simplysmart/polygon` (`../polygon/docs/strefy.md`).
Opis: `README.md`, plan etapów: `docs/README.md`.

## Granice paczki

- **Prefiksy:** strefa `board`; tabele `board_*`, trasy `board.*`, config `board.*`, komendy `board:*`, widoki i teksty
  `board::`, klasy CSS `.bd-*`.
- **Repozytorium jest publiczne:** w kodzie, testach, docs i CHANGELOG tylko generyczne nazwy i fikcyjne dane; marka
  wdrożenia z `APP_NAME`, nazwy klientów, adresy i konta wyłącznie w konfiguracji wdrożenia projektu.
- **Mechanizmy ogólne są w polygonie** (logowanie, uprawnienia, organizacje, kontrahenci, dziennik zdarzeń, toasty,
  pływający panel, PIN): tu tylko config strefy, modele, migracje, plik instalacji, trasy, widoki, teksty i logika
  board. Nie kopiuj klas polygonu; brakujący mechanizm dodaj w polygonie (ogólnie, bez nazwy board).
- **Warstwy jak w polygonie:** Kontroler → Form Request → Action / Query → DTO → widok; model czysty, relacje w traitach.
- **Migracje bez danych:** schemat w migracjach, dane referencyjne w seederach dopisanych do `PackageSeeders`.
- **Układ paczki:** klasy w `src/app/`, zasoby w `src/{config,database,lang,public,resources,routes}`; ścieżki od
  `BoardServiceProvider::ROOT`.
- **Wygląd:** design system ModernGrad (tokeny `--bd-*` i komponenty w SCSS paczki, bez Tailwinda), krój Plus Jakarta
  Sans (OFL) hostowany w paczce, ikony Fluent UI; tła ekranów logowania w `src/resources/backgrounds/`.

## Bramki

PHP ^8.4 (bez składni 8.5; działa też na 8.5), `declare(strict_types=1);`, nagłówek licencji z `pint.json`, PER (Pint).
`composer check` (Pint, PHPStan max) w paczce; testy `tests/Integration` uruchamia projekt
(`php artisan test --compact vendor/simplysmart/board/tests/Integration/<plik>`).

**Język:** docs, CHANGELOG, PHPDoc i commity po polsku; identyfikatory po angielsku.
