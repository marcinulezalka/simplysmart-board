<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/board.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

return [
    'meta_description' => ':name — wsparcie IT i programowanie na godziny dla firm MŚP. Płacisz tokenami za realną pracę, bez etatu i umów na czas nieokreślony.',
    'nav' => [
        'label' => 'Sekcje strony',
        'services' => 'Usługi',
        'pricing' => 'Cennik',
        'faq' => 'Pomoc',
    ],
    'hero' => [
        'badge' => 'Dla firm MŚP',
        'title' => 'Twój dział IT i programiści na godziny — bez etatu, bez czekania',
        'lead' => ':name wspiera Twoją firmę w codziennych problemach z IT, tworzy nowe narzędzia i usprawnia systemy, których już używasz. Płacisz za realną pracę — w modelu tokenów, bez umów na czas nieokreślony.',
        'secondary' => 'Zobacz cennik',
    ],
    'problems' => [
        'title' => 'Znasz ten problem?',
        'lead' => 'Codzienne problemy z IT kosztują Cię czas i pieniądze — a zatrudnienie własnego zespołu programistów rzadko ma sens przy skali MŚP.',
        'downtime' => ['title' => 'Awarie hamują pracę firmy', 'text' => 'Każda godzina przestoju systemu to realne straty, a etatowy informatyk kosztuje więcej niż potrzebujesz.'],
        'integration' => ['title' => 'Systemy nie rozmawiają ze sobą', 'text' => 'Ręczne przepisywanie danych między programami zabiera godziny, które mogłyby zniknąć dzięki jednej integracji.'],
        'contact' => ['title' => 'Brak pomysłu, kogo zapytać', 'text' => 'Freelancerzy znikają, agencje wyceniają miesiącami. Potrzebujesz partnera, który odbiera telefon.'],
    ],
    'services' => [
        'eyebrow' => 'Nasze usługi',
        'title' => 'Wszystko, czego potrzebuje Twoje IT',
        'lead' => 'Jeden zespół, jeden kontakt, jedno rozliczenie — zamiast szukać osobno programisty, konsultanta i wsparcia technicznego.',
        'helpdesk' => ['title' => 'Wsparcie IT i helpdesk na godziny', 'text' => 'Bieżąca pomoc techniczna dla Twojego zespołu — bez czekania w kolejce do zewnętrznej firmy.'],
        'development' => ['title' => 'Programowanie na zlecenie', 'text' => 'Budujemy dedykowane narzędzia i automatyzacje dopasowane do procesów Twojej firmy.'],
        'improvements' => ['title' => 'Usprawnienia istniejących systemów', 'text' => 'Rozwijamy i optymalizujemy narzędzia, które już posiadasz, zamiast wdrażać wszystko od nowa.'],
        'integrations' => ['title' => 'Integracje z zewnętrznymi systemami', 'text' => 'Łączymy Twoje oprogramowanie z API partnerów, płatnościami, kurierami i systemami księgowymi.'],
        'consulting' => ['title' => 'Consulting IT', 'text' => 'Doradzamy przy wyborze technologii i planowaniu rozwoju infrastruktury — zanim popełnisz kosztowny błąd.'],
        'audits' => ['title' => 'Audyty i benchmarki systemów', 'text' => 'Sprawdzamy wydajność i bezpieczeństwo Twoich systemów oraz wskazujemy, co warto poprawić.'],
    ],
    'steps' => [
        'title' => 'Jak wygląda współpraca',
        'lead' => 'Od pierwszego kontaktu do wdrożenia — prosto i bez zbędnych formalności.',
        'tokens' => ['title' => 'Kupujesz tokeny', 'text' => 'Wybierasz pakiet dopasowany do potrzeb Twojej firmy i płacisz z góry za pulę tokenów.'],
        'request' => ['title' => 'Zlecasz pracę', 'text' => 'Zlecasz zadania w strefie klienta — bez formalności i długiego wdrożenia.'],
        'settlement' => ['title' => 'Wykonujemy i rozliczamy', 'text' => 'Realizujemy zadanie, a z puli tokenów odejmujemy tylko realnie wykorzystany czas pracy.'],
    ],
    'pricing' => [
        'eyebrow' => 'Model rozliczeń',
        'title' => 'Płacisz za tokeny, nie za etat',
        'lead' => '1 token = 1 minuta pracy naszego zespołu (programowanie, wsparcie IT, consulting) — :rate netto za godzinę. Kupujesz pakiet tokenów i zużywasz je w dowolnym momencie, bez terminu ważności.',
        'package' => 'Pakiet',
        'featured' => 'Najczęściej wybierany',
        'net' => 'netto',
        'tokens' => ':tokens tokenów (:hours h pracy zespołu)',
        'token_price' => ':price netto za token / minutę',
        'order' => 'Zamów',
        'vat' => 'Ceny netto. Do każdej kwoty doliczamy VAT zgodnie z obowiązującą stawką.',
        'comparison' => 'Dla porównania: pełny koszt pracodawcy jednego etatu programisty to ok. :cost miesięcznie — to ok. :tokens tokenów w naszym modelu.',
    ],
    'plans' => [
        'starter' => ['name' => 'Starter', 'text' => 'Na start i drobne prace bieżące.', 'feature' => 'Bez terminu ważności'],
        'pro' => ['name' => 'Pro', 'text' => 'Dla firm z regularnymi potrzebami IT.', 'feature' => 'Priorytetowa obsługa zgłoszeń'],
        'business' => [
            'name' => 'Business',
            'text' => 'Duży projekt, integracja lub stałe wsparcie na innych warunkach.',
            'price' => 'Wycena na zapytanie',
            'scope' => 'Zakres i cena dopasowane do potrzeb',
            'sla' => 'Umowa SLA dla dużych firm',
        ],
    ],
    'faq' => [
        'title' => 'Najczęściej zadawane pytania',
        'tokens' => ['question' => 'Czym są tokeny i jak się rozliczają?', 'answer' => 'Token to minuta pracy naszego zespołu. Kupujesz pakiet tokenów, a my odejmujemy z puli tylko czas realnie poświęcony na Twoje zgłoszenia.'],
        'change' => ['question' => 'Czy mogę zmienić pakiet w trakcie współpracy?', 'answer' => 'Tak. W każdej chwili możesz dokupić tokeny albo wybrać inny pakiet, zależnie od bieżących potrzeb Twojej firmy.'],
        'start' => ['question' => 'Jak szybko zaczynacie działać?', 'answer' => 'Po pierwszej rozmowie i akceptacji zakresu prac zwykle zaczynamy w ciągu 2–3 dni roboczych.'],
        'projects' => ['question' => 'Czy zajmujecie się też jednorazowymi projektami?', 'answer' => 'Tak, obok pakietów tokenów realizujemy również projekty jednorazowe wyceniane indywidualnie — np. audyty czy większe wdrożenia.'],
        'technologies' => ['question' => 'Jakich technologii używacie?', 'answer' => 'Dobieramy technologie do potrzeb klienta i systemów, które już posiada — najczęściej pracujemy w oparciu o nowoczesne rozwiązania webowe i integracje API.'],
    ],
    'cta' => [
        'title' => 'Umówmy prezentację',
        'text' => 'Umów bezpłatną rozmowę i dowiedz się, ile tokenów potrzebuje Twoja firma.',
    ],
    'contact' => [
        'demo' => 'Umów prezentację',
        'demo_subject' => 'Prośba o prezentację',
        'order_subject' => 'Zamówienie pakietu :plan',
    ],
    'portal_action' => 'Strefa klienta',
    'team_action' => 'Logowanie zespołu',
    'legal' => 'Dokumenty prawne',
    'footer' => 'Wsparcie IT i programowanie dla MŚP.',
    'copyright' => '© :year :name',
];
