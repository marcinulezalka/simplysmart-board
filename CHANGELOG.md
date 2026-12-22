# Changelog

Format: [Keep a Changelog](https://keepachangelog.com/pl/1.1.0/), wersje: [SemVer](https://semver.org/lang/pl/).

## [Unreleased]

### Zmienione

- Tło aplikacji strefy zespołu po zalogowaniu (`body.bd-body`, `--bd-grad-glow` i `--bd-color-neutral-background3`)
  zneutralizowane do odcieni szarości w obu motywach (jasnym i ciemnym) i obu akcentach (fiolet, zieleń) — już nie
  przyjmuje koloru wiodącego akcentu; reszta tokenów `--bd-color-neutral-background*` (karty, stany najechania)
  bez zmian.
- Wygląd strefy zespołu i portalu klienta w design systemie ModernGrad zamiast Fluent 2: lawendowe tło z poświatą,
  białe karty z obrysem i miękkim fioletowym cieniem, przycisk główny w gradiencie fioletu z poświatą, pola na
  fioletowym tle z obrysem w fokusie, pigułki statusów, marka w pasku bocznym w gradiencie. Nazwy tokenów `--bd-*`
  bez zmian (widoki i klasy `.bd-*` zostają), nowe tokeny: gradienty (`--bd-grad-*`), `--bd-shadow-cta`,
  `--bd-color-tint-background`, `--bd-color-brand-ink`, `--bd-color-input-stroke`, `--bd-border-radius-xx-large`.
  Motyw jasny, ciemny i oba tryby WCAG (AA, AAA) przeliczone na fiolet ModernGrad.
- Ekrany logowania (logowanie, kod, PIN, reset PIN-u, blokada): tło na całą stronę z `src/resources/backgrounds/`
  (zdjęcie poziome z kartą po lewej, pionowe z kartą u góry), karta półprzezroczysta z rozmyciem tła (w trybach WCAG
  pełna).
- Kolorystyka motywu do wyboru w konfiguracji wdrożenia: `BOARD_THEME_ACCENT=violet` (domyślnie) albo `green`
  (`board.theme.accent`, `Enums\ThemeAccent`, atrybut `data-accent` na `<html>`) — zielony akcent ma własne tokeny
  dla motywu jasnego, ciemnego i obu trybów WCAG.
- Krój Plus Jakarta Sans (OFL, wersja zmienna, latin i latin-ext) hostowany w paczce zamiast Segoe UI z Selawikiem;
  pliki Selawik usunięte.

### Dodane

- Filtry skrzynki i dziennik Inbox (etap 6, rozszerzenie): reguły filtra skrzynki (pole — nadawca, temat albo
  odbiorca z nagłówka `To`; tryb — biała lista „Dołącz” albo czarna lista „Wyklucz”, która zawsze wygrywa, nawet gdy
  inna reguła też pasuje; `Ustawienia → Integracja poczty`) decydują, który nowy wątek maila zakłada zgłoszenie
  automatycznie — bez żadnej reguły „Dołącz” zakłada każdy (zachowanie sprzed filtrów, działa też z samymi regułami
  „Wyklucz” — zakłada wszystko poza wykluczonym), z regułami „Dołącz” wystarczy dopasowanie jednej (logika OR).
  Dopasowanie i pola (`Polygon\Mail\Rules\MailboxRuleField`/`MailboxRuleMode`, `Polygon\Mail\Rules\MatchesMailboxRules`)
  to wspólny mechanizm w `simplysmart/polygon` — reguły i skrzynka zostają własne board, inne strefy mogą
  skorzystać z tego samego mechanizmu bez kopiowania logiki dopasowania. Każdy nowy wątek trafia też do dziennika
  Inbox (`Models\InboxEntry`, numer INB-n, nowa sekcja paska bocznego) — niedopasowany czeka tam na ręczną
  rejestrację zgłoszenia. Odpowiedzi w istniejącym wątku (nagłówki albo numer `[ZG-n]` w temacie) nadal pomijają
  filtry i dziennik — dopisują się wprost do wątku zgłoszenia.
- `BOARD_LANDING_ROOT=true` (przy niepustym `BOARD_SLUG`): landing na stronie głównej domeny (`/`), a strefa zespołu
  pod swoim slugiem — logowanie `/board/signin`, wejście `/board` prowadzi gościa na logowanie, a formularz
  dopasowania wraca na landing na `/`.
- Landing welcon na wejściu do strefy (strona główna przy pustym `BOARD_SLUG`) w osobnym ciemnym motywie (obsydian
  i neonowa limonka, bez arkuszy Fluent 2): hero z kartą „Rdzeń inżynieryjny” (kapsuła z fazami planowanie, omówienie,
  wdrożenie), schemat przepływu z wyborem etapu, sekcja „Kasujemy dług i zabezpieczamy” z przełącznikiem stanu
  przed i po wdrożeniu (klawisz ctrl), karty pakietów 5 000, 10 000 i 15 000 zł z kalkulatorem RBH do 30 000 zł
  (stawka od `BOARD_RBH_RATE_MAX` do `BOARD_RBH_RATE_MIN` za RBH, rekomendowany zakres), partnerzy simplysmart,
  polygon, dhosting.pl (kod rabatowy) i tpay, „Zaloguj” do strefy klienta i dyskretne „Logowanie zespołu”. Stopka
  linkuje opublikowane polityki prywatności i cookies, a pasek zgody na cookies polygonu ma okno ustawień kategorii
  i odsyła do ustawień przeglądarki. Formularz dopasowania (okno modalne, bez JS sekcja) z przyciskami opcji
  z ikonami, suwakiem liczby użytkowników 1–100+ i pytaniem o opisane i stosowane procesy działania ocenia zgłoszenie (pozytywne dopasowanie z pakietem, budżet poniżej progu albo brak dopasowania), pokazuje wynik
  i zapisuje zgłoszenie w bazie jako zgłoszenie board (bez maila; organizacja `BOARD_LANDING_ORGANIZATION`, kolejka ze
  źródłem „Formularz na stronie”, brak dopasowania z niskim priorytetem) — zespół odpowiada z wątku zgłoszenia; z
  limitem żądań, zgodą na kontakt i pułapką na boty. Landing jest indeksowany; zalogowany członek zespołu trafia jak dotąd na swoją stronę
  startową.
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
- Zgłoszenia i SLA (etap 3): kolejki zgłoszeń w ustawieniach (źródło, SLA pierwszej odpowiedzi i rozwiązania
  w godzinach, zegar: godziny kalendarzowe albo godziny pracy bez dni wolnych kraju z polygonu), zgłoszenia
  z numerem ZG w organizacji, terminem SLA z kolejki, priorytetem, osobą przypisaną i klientem oraz kolejką
  z projektu; wątek z odpowiedzią wysyłaną mailem przez mailer organizacji (`Message-ID`, `In-Reply-To`)
  i notatkami wewnętrznymi, „Przypisz”, „Rozwiąż”, ponowne otwarcie, lista z filtrem stanu i plakietką SLA.
  Pulpit z kartami „Kolejka SLA”, „Projekty w toku” i „Ostatnie zgłoszenia”; liczba zgłoszeń na liście klientów,
  zgłoszenia i kolejka na widoku projektu. Nowe tabele `board_queues`, `board_tickets`, `board_ticket_messages`
  i kolumna `board_projects.queue_id`; uprawnienia tras `tickets.*` i `settings.manage`.
- Czas pracy (etap 4): licznik z jednym trwającym segmentem na konto, start i stop JSON-em (bez JS zwykłym
  formularzem), start zadania o tym samym tytule i projekcie tego dnia dopisuje segment, segment kończy się sam
  o północy albo po `BOARD_TIME_MAX_RUNNING_HOURS`; monitoring dnia na pulpicie z edycją godzin i usuwaniem
  z dwustopniowym potwierdzeniem, ekran „Czas pracy” z kartami zespołu (`time.team`) i panel czasu na pływającym
  panelu polygonu z licznikiem liczonym od chwili startu z serwera. Nowe tabele `board_time_tasks`
  i `board_time_segments`, skrypt strefy `resources/js/board.js`.
- Sejf haseł (etap 5): wpisy projektów z sekretem szyfrowanym osobnym kluczem `BOARD_VAULT_KEY`
  (`board:vault:key` zapisuje go w `.env` bez wypisywania, `board:vault:reencrypt` przepisuje wpisy po zmianie
  klucza), widoczność dla zespołu projektu, osób z dostępem (podgląd / edycja) i `vault.manage`, odsłonięcie po PIN-ie
  konta w modalu z ukryciem po 30 s i kopiowaniem, jednorazowe linki czasowe (do 24 h, skrót HMAC tokenu), dziennik
  dostępu tylko do dopisywania, karta „Zasady sejfu” w ustawieniach. Nowe tabele `board_vault_entries`,
  `board_vault_grants`, `board_vault_access_log`, `board_vault_links`; trasy `vault.*`.
- Integracja poczty (etap 6): skrzynka IMAP organizacji (ekran „Integracja poczty”: host tylko publiczny, hasło
  szyfrowane, kolejka nowych zgłoszeń, „Testuj połączenie”, „Synchronizuj teraz”), synchronizacja na kolejce
  i w cronie (`board:mail:sync`, `BOARD_MAIL_SYNC_MINUTES`), import maili bez duplikatów jako nowe zgłoszenia albo
  odpowiedzi w wątku (`In-Reply-To`, `References`, `[ZG-n]` w temacie; oczekujące i rozwiązane wraca do „w toku”),
  przycisk „Z poczty (n)” na liście zgłoszeń. Nowa tabela `board_mailboxes`, zależność `webklex/php-imap` ^6.2.
- Import danych startowych (etap 7): `board:import` z pliku CSV — klienci (dopasowani po NIP albo nazwie) i projekty
  (pomijane, gdy kod już jest), cały plik w jednej transakcji, `--dry-run` bez zapisu.
- Portal klienta (etap 8): strefa `board_client` (`BOARD_CLIENT_SLUG`, domyślnie `/portal`) z logowaniem kodem
  i PIN-em, zgłoszenia i projekty jednego klienta (bez notatek wewnętrznych, budżetu i stawek), nowe zgłoszenie
  i odpowiedź wznawiająca zgłoszenie; Ustawienia → Portal klienta do nadawania i odbierania dostępu. Nowe tabele
  strefy `board_client_*` i `board_portal_access` (z historią).

### Zmienione

- Nowy klient z osobą kontaktową zapisywany przez `Clients\AddClient` (transakcja poza kontrolerem) — bez zmiany
  zachowania.
- Konto strefy w `BoardContext` i `PortalContext` przez `CurrentAccount::requireOf()` polygonu zamiast własnego
  sprawdzenia klasy (bez zmiany zachowania — 403 jak dotąd).
- Adresy e-mail zgłaszającego (`board_tickets.requester_email`) i nadawcy wiadomości
  (`board_ticket_messages.sender_email`) szyfrowane w bazie (cast `encrypted`) z indeksem ślepym HMAC polygonu
  (`requester_email_hash`, `sender_email_hash`, wyszukiwanie `whereEmail()`). Po migracji adresy zapisane wcześniej
  jawnie szyfruje raz `php artisan board:emails:encrypt`.
- Poczta na wspólnym kliencie IMAP polygonu (`Contracts\ImapClient`, DirectoryTree/ImapEngine) zamiast
  `webklex/php-imap` (zależność usunięta): szyfrowanie skrzynki wymagane (bez opcji „bez szyfrowania”), certyfikat
  zawsze weryfikowany, HTML maili zamieniany na czysty tekst. Treść wiadomości zgłoszeń szyfrowana w bazie (cast
  `encrypted`, kolumna `mediumText`), folder archiwum skrzynki (`archive_folder`, pusty — `Archiwum`) — przetworzone
  maile są zawsze przenoszone ze skrzynki. Usunięte `Contracts\MailboxClient`, `Mail\Inbox\WebklexMailboxClient`, `IncomingMail`,
  `MailboxUnavailable`. Model skrzynki na `ImapMailbox` polygonu (dziedziczenie), walidacja na `ImapSettingsRules`, testy na
  `FakeImapClient` polygonu (usunięty własny fake); hasło skrzynki najwyżej 255 znaków.
- Przegląd SOLID i DRY (etap 9): formularze strefy dziedziczą `Http\Requests\BoardFormRequest`, a tokeny klienta,
  projektu i kolejki oraz zespół sprawdza wstrzykiwany `Http\Requests\TeamRecords` (zamiast cechy
  `ResolvesTeamRecords`); skrzynkę organizacji czyta jedno zapytanie `Queries\OrganizationMailbox`; kontrolery
  dostają zapytania przez konstruktor zamiast `app()`; szyfrowanie skrzynki IMAP używa enuma `MailEncryption`
  polygonu (bez własnej kopii); wzorce tokenów tras sejfu biorą długość z `MainModel::TOKEN_LENGTH`
  i `VaultLinks::TOKEN_LENGTH`.

### Poprawione

- Ustawienie `BOARD_MAIL_SYNC_MINUTES`, `BOARD_MAIL_INITIAL_DAYS`, `BOARD_MAIL_BATCH` albo
  `BOARD_TIME_MAX_RUNNING_HOURS` w `.env` wywalało `schedule:run` co minutę błędem `Repository::integer()`
  („must be an integer, string given”) — `env()` nie rzutuje liczbowego stringa z `.env` na `int`. Config czyta je
  teraz przez `$envInt` (jak `polygon.php`), więc zostają natywnym `int` niezależnie od tego, czy zmienna jest
  ustawiona.
- Pole kolejki na stronie integracji poczty (`settings/mail`) miało etykietę „Kolejka nowych zgłoszeń” — niejasną
  przy pustej kolejce i błędzie walidacji „wymagane”. Nazwa to teraz „Kolejka zgłoszeń z poczty”.
- Testy integracyjne (`BoardTestCase`, `Zones/BoardZoneTest`) nie zakładały organizacji hero przed
  `polygon:install` — niewidoczne w izolacji, ale `Install\ThemeInstaller` polygonu zaczyna jej wymagać, gdy obok
  board jest zainstalowane `simplo` (jedyna paczka z sekcją `"theme"` w pliku instalacji). Każde takie wywołanie
  poprzedzone teraz `$this->seed(HeroOrganizationSeeder::class)`.
