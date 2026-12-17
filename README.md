# simplysmart/board

Zarządzanie pracą zespołu na rdzeniu `simplysmart/polygon`: projekty klientów, zgłoszenia z SLA, czas pracy, sejf haseł
i integracja poczty (strefa `board`). Wygląd: design system ModernGrad (tokeny jasny/ciemny i dwa tryby
WCAG, krój Plus Jakarta Sans, ikony Fluent UI), układ: pasek boczny 264 px, navbar 60 px, treść.

Paczka Composer: `simplysmart/board`, namespace `Simplysmart\Board\`. Stan: **etap 4** (strefa, logowanie i powłoka
aplikacji, klienci, projekty, zgłoszenia i SLA, czas pracy). Plan etapów: [docs/README.md](docs/README.md).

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
| `BOARD_SLUG` | `board` | segment URL strefy; pusty (`BOARD_SLUG=`) — strefa w katalogu głównym domeny, a jej wejście (landing dla gości) jest stroną główną |
| `BOARD_CLIENT_SLUG` | `portal` | segment URL portalu klienta (strefa `board_client`, etap 8) |
| `BOARD_LANDING_ROOT` | `false` | `true` przy niepustym `BOARD_SLUG` — landing na stronie głównej domeny (`/`, trasa `board.landing`, `Landing\LandingRoutes`), a strefa zespołu pod swoim slugiem (logowanie `/<slug>/signin`, wejście `/<slug>` prowadzi gościa na logowanie); formularz dopasowania zostaje pod `/<slug>/dopasowanie` |
| `BOARD_LANDING_TAGLINE` | — | opis pod nagłówkiem landingu (wejście do strefy); pusty — tekst `board::landing.hero.lead` z pakietami z cennika |
| `BOARD_LANDING_ORGANIZATION` | — | klucz organizacji z pliku instalacji (np. `welcon`), w której formularz dopasowania z landingu zakłada zgłoszenia (kolejka ze źródłem „Formularz na stronie”, jeśli jest); pusty — jedyna organizacja poza hero |
| `BOARD_RBH_RATE_MIN` / `_MAX` | `200` / `260` | stawka netto za RBH (zł) przy największym i najmniejszym pakiecie (`board.landing.rbh.packages`: 5 000, 10 000, 15 000 zł); kalkulator (krok 500 zł, suwak do `board.landing.rbh.calculator_max`, domyślnie 30 000 zł) i formularz liczą stawki pośrednie liniowo; powyżej największego pakietu obowiązuje `BOARD_RBH_RATE_MIN` |
| `BOARD_WORK_HOURS_START` / `_END` | `08:00` / `16:00` | godziny pracy zespołu (SLA w trybie godzin pracy, etap 3) |
| `BOARD_WORK_DAYS` | `1,2,3,4,5` | dni pracy, ISO (1 = poniedziałek) |
| `BOARD_SLA_DEFAULT_CLOCK` | `business` | domyślny zegar SLA nowej kolejki: `calendar` (24/7) albo `business` (godziny pracy) |
| `BOARD_TIME_MAX_RUNNING_HOURS` | `10` | po ilu godzinach licznik czasu zatrzymuje się sam (etap 4) |
| `BOARD_VAULT_KEY` | — | klucz sejfu (`base64:` + 32 bajty), zapisuje go `php artisan board:vault:key`; bez niego sejf nie zapisze ani nie odsłoni wpisu (etap 5) |
| `BOARD_VAULT_PREVIOUS_KEY` | — | poprzedni klucz sejfu tylko na czas `board:vault:reencrypt` |
| `BOARD_MAIL_SYNC_MINUTES` | `5` | co ile minut cron kolejkuje synchronizację skrzynek IMAP (`0` — tylko „Synchronizuj teraz”; etap 6) |
| `BOARD_MAIL_INITIAL_DAYS` | `7` | ile dni wstecz sięga pierwsza synchronizacja skrzynki |
| `BOARD_MAIL_BATCH` | `100` | najwięcej wiadomości w jednej synchronizacji |
| `BOARD_THEME_ACCENT` | `violet` | kolorystyka motywu ModernGrad strefy i portalu: `violet` albo `green` |

## Wygląd

- Arkusze: `src/resources/scss/app.scss` (komponenty `.bd-*`), `board/theme.scss` (tokeny ModernGrad `--bd-*` — nazwy
  z Fluent 2, wartości z ModernGrad — jasny i ciemny, `auto` według systemu), `board/wcag/theme.scss` (AA) i `board/wcag-contrast/theme.scss` (AAA, także `auto`
  przy `prefers-contrast: more`); wejścia: `Support\BoardAssets`.
- Krój: Plus Jakarta Sans (OFL, `src/resources/fonts/plus-jakarta-sans/LICENSE.txt`, wersja zmienna 200–800, zakresy
  latin i latin-ext) hostowany w paczce.
- Tła logowania: `src/resources/backgrounds/crocodile-light-wide.jpg` (poziome, karta po lewej) i
  `crocodile-light-tall.jpg` (pionowe, karta u góry), wybierane w CSS według proporcji ekranu.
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
| `board_tickets` | `Models\Ticket` | zgłoszenie: numer w organizacji (ZG-n), klient, projekt, kolejka, priorytet, przypisany, e-mail zgłaszającego (szyfrowany, indeks `requester_email_hash`), termin SLA, stan `Enums\TicketStatus` |
| `board_time_tasks` | `Models\TimeTask` | zadanie dnia: konto, projekt, `work_date`, tytuł i tytuł znormalizowany (unikalne z kontem, projektem i dniem) |
| `board_time_segments` | `Models\TimeSegment` | segment zadania: początek, koniec (null — trwa) |
| `board_ticket_messages` | `Models\TicketMessage` | wątek: kierunek (zgłaszający, odpowiedź, notatka), autor albo nadawca (adres szyfrowany, indeks `sender_email_hash`), `message_id` maila (unikalny), chwila wysłania |
| `board_vault_entries` | `Models\VaultEntry` | wpis sejfu: projekt, rodzaj `Enums\VaultEntryKind`, login, adres, notatki, sekret zaszyfrowany kluczem sejfu (ukryty w serializacji) |
| `board_vault_grants` | `Models\VaultGrant` | dostęp osoby do wpisu: podgląd albo edycja |
| `board_vault_access_log` | `Models\VaultAccess` | dziennik dostępu (tylko dopisywanie): konto, zdarzenie `Enums\VaultAction`, IP, przeglądarka |
| `board_mailboxes` | `Models\Mailbox` | skrzynka IMAP organizacji (jedna): host, port, szyfrowanie `Enums\MailEncryption` polygonu (wymagane), login, hasło (cast `encrypted`), folder, folder archiwum (pusty — `Archiwum`), kolejka nowych zgłoszeń, ostatnia synchronizacja i błąd |
| `board_mailbox_filters` | `Models\MailboxFilter` | reguła filtra skrzynki: pole `Enums\MailboxFilterField` (nadawca, temat, odbiorca) i szukany fragment |
| `board_inbox_entries` | `Models\InboxEntry` | dziennik Inbox: numer w organizacji (INB-n), skrzynka, nadawca (szyfrowany, indeks `sender_email_hash`), temat, treść (cast `encrypted`), `message_id` (unikalny), zgłoszenie (null — czeka na ręczną decyzję) |
| `board_vault_links` | `Models\VaultLink` | link czasowy: skrót HMAC tokenu, ważność (do 24 h), chwila otwarcia |

Termin SLA (`Tickets\SlaCalendar`): start plus czas rozwiązania kolejki; godziny kalendarzowe biegną całą dobę,
godziny pracy tylko w `BOARD_WORK_HOURS_*` w dni `BOARD_WORK_DAYS` strefy `APP_TIMEZONE`, bez dni wolnych kraju
aplikacji (`HolidaysIn` polygonu). Zmiana czasu kolejki nie przelicza otwartych zgłoszeń. Odpowiedź
(`Tickets\TicketReplies`) zapisuje się w wątku zawsze, a mailem idzie przez skrzynkę „noreply” organizacji, gdy ją ma.

Czas pracy (`Time\TimeTracker`, reguła w `Time\TimeClock`): jeden trwający segment na konto, dzień pracy w strefie
`APP_TIMEZONE`, trwający segment kończy się przy odczycie licznika o północy albo po `BOARD_TIME_MAX_RUNNING_HOURS`
(co pierwsze), więc zapomniany licznik nie nalicza godzin bez cronu.

Sejf (`Vault\*`): sekret szyfruje `Vault\VaultCipher` kluczem `BOARD_VAULT_KEY` (AES-256-GCM, nie APP_KEY — zrzut bazy
bez klucza nic nie odsłania). Wpis widzą osoby z `vault.manage`, zespół projektu z `vault.view` i osoby z dostępem
(`Vault\VaultAccessPolicy`); spoza tego kręgu wpis daje 404. Odsłonięcie (`Vault\VaultReveal`) sprawdza PIN konta
przez `PinVerifier` polygonu (limit prób i blokada konta), każda próba, kopia i link trafiają do dziennika, a sekret
znika z ekranu po 30 s. Link czasowy (`Vault\VaultLinks`) działa raz i najwyżej 24 h, w bazie zostaje skrót HMAC
tokenu. Zmiana klucza: `board:vault:key --force` (stary klucz do `BOARD_VAULT_PREVIOUS_KEY`), potem
`board:vault:reencrypt`. Kopię klucza trzymaj poza serwerem — bez niej wpisów nie da się odzyskać.

Import danych startowych (`board:import plik.csv --organization=<id albo nazwa> [--dry-run]`, `Import\ImportStartData`):
jeden wiersz CSV (UTF-8, separator `;` albo `,`) to klient z opcjonalnym projektem; kolumny `client` (wymagana), `nip`,
`email`, `phone`, `city`, `contact`, `project_code`, `project_name`, `status`, `starts_on`, `due_on` (RRRR-MM-DD),
`budget`, `hourly_rate` (zł, np. `12 500,50`). Klienta szuka po NIP albo nazwie, projekt o istniejącym kodzie pomija,
więc ponowny import nic nie dubluje; błędny wiersz albo `--dry-run` wycofuje cały plik. Haseł sejfu nie importuje się
z pliku.

Poczta (`Mail\Inbox\*`, ekran „Integracja poczty” w ustawieniach): `board:mail:sync` (cron co
`BOARD_MAIL_SYNC_MINUTES`) i „Synchronizuj teraz” kolejkują `Jobs\SyncMailboxJob`; `Mail\Inbox\SyncMailbox` pobiera
wiadomości od ostatniej synchronizacji z zakładką 24 h, a `Mail\Inbox\ImportIncomingMail` odrzuca maile już
zaimportowane (`Message-ID`, bez niego skrót treści — unikalne `board_ticket_messages.message_id`). Odpowiedź trafia
do wątku po `In-Reply-To` / `References` albo po `[ZG-n]` w temacie; inny mail otwiera zgłoszenie w kolejce skrzynki.
Klient IMAP to wspólny `Contracts\ImapClient` polygonu (DirectoryTree/ImapEngine, `Mailbox::imapSettings()`): tylko
host publiczny (`Security\PublicHost`, przy zapisie i przed połączeniem), zawsze SSL albo STARTTLS z weryfikacją
certyfikatu, HTML zamieniany na czysty tekst, bez oznaczania wiadomości jako przeczytanych i bez pobierania
załączników. Treść wiadomości zgłoszeń (`board_ticket_messages.body`) oraz adresy zgłaszającego i nadawcy są szyfrowane w bazie
(cast `encrypted`, `APP_KEY`); adres wyszukuje się po indeksie ślepym HMAC polygonu (`Models\Concerns\IndexesEncryptedEmails`,
`whereEmail()`). Adresy zapisane jawnie przed tą zmianą szyfruje raz `php artisan board:emails:encrypt` (po migracji).
Przetworzone maile są zawsze przenoszone ze skrzynki do folderu archiwum (pusty — `Archiwum`, folder powstaje sam). Synchronizacja wymaga workera
kolejki (`polygon-cron` przy `QUEUE_CONNECTION=database`).

Filtry skrzynki i Inbox (`Mail\Inbox\MatchMailboxFilters`, `Models\MailboxFilter`, ekran „Integracja poczty”): każdy
nowy wątek maila (nie odpowiedź w istniejącym zgłoszeniu — ta zawsze pomija filtry i dopisuje się do wątku) trafia
do dziennika Inbox (`Models\InboxEntry`, sekcja paska bocznego, numer INB-n) i zakłada zgłoszenie automatycznie, gdy
pasuje do reguły filtra skrzynki — bez żadnej reguły zakłada każdy (zachowanie sprzed filtrów), z regułami wystarczy
dopasowanie jednej (logika OR, bez rozróżniania wielkości liter). Niedopasowany wątek czeka w Inbox na ręczną
rejestrację (`Mail\Inbox\RegisterInboxEntry`, `tickets.manage`).

Formularz dopasowania z landingu (`Landing\LandingTickets`) nie wysyła maila: zakłada zgłoszenie w organizacji
`BOARD_LANDING_ORGANIZATION` (w pierwszej aktywnej kolejce ze źródłem „Formularz na stronie”, jeśli jest) z wynikiem
oceny i odpowiedziami w treści; zespół odpowiada zgłaszającemu z wątku zgłoszenia.

Klient to kontrahent polygonu (bez własnej tabeli). Zapis: `Projects\SaveProject`, `Projects\ProjectMilestones`,
`Projects\AddProjectNote`; odczyt: `Queries\ProjectList`, `Queries\TeamAccounts`. Testy ekranów dziedziczą
`Tests\Integration\BoardTestCase` (projekt mapuje `Simplysmart\Board\Tests\` w `autoload-dev`).

## Portal klienta

Strefa `board_client` (`/portal`, provider `ClientPortalServiceProvider`, konta `board_client_accounts`) dla osób
klientów. Dostęp nadaje zespół z uprawnieniem ustawień w Ustawienia → Portal klienta: konto portalu z adresem
e-mail, przypisane do jednego kontrahenta organizacji (`board_portal_access`, z historią). Osoba loguje się kodem
z e-maila i PIN-em na tych samych ekranach co zespół i widzi tylko zgłoszenia i projekty swojego klienta: wątek bez
notatek wewnętrznych, nowe zgłoszenie (adres konta jako zgłaszający) i odpowiedź, która wznawia zgłoszenie
oczekujące albo rozwiązane. Projekty pokazują kod, nazwę, stan i termin, bez budżetu i stawek. Odebranie dostępu usuwa
konto portalu.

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
