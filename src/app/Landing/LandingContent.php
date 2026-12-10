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

use Simplysmart\Board\Enums\Icon;

/**
 * Sekcje treści landingu sprzedażowego (widok `board::landing`): klucze tekstów `board::landing.<sekcja>.<klucz>.*`
 * w kolejności wyświetlania, z ikoną tam, gdzie sekcja ją pokazuje.
 */
final class LandingContent
{
    /** Problemy klienta: klucz => ikona. */
    public const array PROBLEMS = [
        'downtime' => Icon::Warning,
        'integration' => Icon::PlugDisconnected,
        'contact' => Icon::Question,
    ];

    /** Usługi: klucz => ikona. */
    public const array SERVICES = [
        'helpdesk' => Icon::Headset,
        'development' => Icon::Code,
        'improvements' => Icon::Wrench,
        'integrations' => Icon::PlugConnected,
        'consulting' => Icon::Lightbulb,
        'audits' => Icon::Gauge,
    ];

    /** Kroki współpracy. */
    public const array STEPS = ['tokens', 'request', 'settlement'];

    /** Pytania FAQ. */
    public const array FAQ = ['tokens', 'change', 'start', 'projects', 'technologies'];

    /** Kotwice nawigacji nagłówka: klucz tekstu `board::landing.nav.*` => id sekcji. */
    public const array NAV = [
        'services' => 'uslugi',
        'pricing' => 'cennik',
        'faq' => 'faq',
    ];
}
