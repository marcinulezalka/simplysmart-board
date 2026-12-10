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

namespace Simplysmart\Board\Landing;

/**
 * Sekcje treści landingu (widok `board::landing`): klucze tekstów `board::landing.<sekcja>.<klucz>.*` w kolejności
 * wyświetlania i dane rysunków (wypełnienie kapsuły faz, węzły schematu przepływu).
 */
final class LandingContent
{
    /** Kotwice nawigacji nagłówka: klucz tekstu `board::landing.nav.*` => id sekcji. */
    public const array NAV = [
        'architecture' => 'architektura',
        'cyber' => 'dlug-cyber',
        'calculator' => 'tokeny-kalkulator',
        'partners' => 'partnerzy',
    ];

    /** Fazy kapsuły w hero: klucz => górna krawędź wypełnienia w układzie SVG (20 — pełna, 260 — pusta). */
    public const array PHASES = [
        'planning' => 165,
        'discussion' => 98,
        'deployment' => 20,
    ];

    /** Metryki pod przyciskami hero. */
    public const array METRICS = ['rate', 'reaction', 'support'];

    /** Węzły schematu przepływu w kolejności etapów. */
    public const array FLOW = ['planning', 'tokens', 'deployment', 'security', 'support'];

    /** Opisy pakietów cennika w kolejności pakietów z Landing\RbhPricing (nadmiarowe pakiety biorą ostatni). */
    public const array PACKAGE_TIERS = ['start', 'popular', 'lowest'];

    /** Liczba punktów opisu każdego pakietu (`board::landing.packages.<poziom>.features.<n>`). */
    public const int PACKAGE_FEATURES = 3;

    /** Pozycja wyróżnionego pakietu (ramka i główny przycisk). */
    public const int FEATURED_TIER = 1;

    /** Wiersze porównania „przed / po” w sekcji długu technologicznego i bezpieczeństwa. */
    public const array CYBER = ['debt', 'traps', 'reaction', 'model'];

    /** Partnerzy: klucz tekstów => adres strony (null — bez odnośnika). */
    public const array PARTNERS = [
        'simplysmart' => 'https://simplysmart.pl',
        'polygon' => null,
        'dhosting' => 'https://dhosting.pl',
        'tpay' => 'https://tpay.com',
    ];

    /** Strona partnera kooperacyjnego w opisie sekcji partnerów. */
    public const string COOPERATION_URL = 'https://simplysmart.pl';
}
