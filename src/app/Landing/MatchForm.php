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
 * Formularz dopasowania landingu: nazwy pól, dozwolone odpowiedzi pól wyboru z ikonami przycisków (teksty
 * `board::landing.match.options.<pole>.<opcja>`) i zakres suwaka liczby użytkowników — wspólne dla walidacji
 * (Http\Requests\LandingMatchRequest), oceny (Landing\MatchAssessment), widoku i maila.
 */
final class MatchForm
{
    public const string COMPANY = 'company';

    public const string EMAIL = 'email';

    public const string PHONE = 'phone';

    public const string INDUSTRY = 'industry';

    public const string SYSTEMS = 'systems';

    public const string USERS = 'users';

    public const string PROCESSES = 'processes';

    public const string TRAINING = 'training';

    public const string TECH_DEBT = 'tech_debt';

    public const string IT_DEPARTMENT = 'it_department';

    public const string SECURITY = 'security';

    public const string BUDGET = 'budget';

    public const string DATA_PROTECTION = 'data_protection';

    public const string APPROACH = 'approach';

    public const string CONSENT = 'consent';

    /** Pułapka na boty: pole ukryte przed ludźmi, wypełnione — zgłoszenie jest pomijane bez komunikatu. */
    public const string TRAP = 'website';

    public const string BUDGET_BELOW = 'below';

    public const string APPROACH_PLANNED = 'planned';

    public const string APPROACH_CHEAP = 'cheap_rush';

    public const string PROCESSES_APPLIED = 'applied';

    public const int USERS_MIN = 1;

    /** Najwyższa wartość suwaka — oznacza „100 i więcej”. */
    public const int USERS_MAX = 100;

    public const int TEXT_MAX = 255;

    public const int LONG_TEXT_MAX = 2000;

    /** Pola tekstowe w kolejności formularza: pole => wymagane. */
    public const array TEXT_FIELDS = [
        self::COMPANY => true,
        self::EMAIL => true,
        self::PHONE => false,
        self::INDUSTRY => true,
        self::SYSTEMS => true,
    ];

    /**
     * Pola wyboru (przyciski opcji) w kolejności formularza: pole => odpowiedź => ikona. Budżet ma osobne opcje: `below`
     * i kwoty pakietów z cennika.
     */
    public const array CHOICES = [
        self::PROCESSES => [self::PROCESSES_APPLIED => Icon::Flowchart, 'partial' => Icon::TaskList, 'none' => Icon::Warning],
        self::TRAINING => ['full' => Icon::People, 'partial' => Icon::Person, 'none' => Icon::Success],
        self::TECH_DEBT => ['high' => Icon::Warning, 'medium' => Icon::Wrench, 'low' => Icon::Success],
        self::IT_DEPARTMENT => ['external' => Icon::Headset, 'small' => Icon::Person, 'large' => Icon::People],
        self::SECURITY => ['low' => Icon::ShieldError, 'basic' => Icon::Shield, 'good' => Icon::ShieldCheck, 'high' => Icon::ShieldLock],
        self::APPROACH => [self::APPROACH_PLANNED => Icon::CalendarCheck, self::APPROACH_CHEAP => Icon::Flash],
    ];

    /** Ikona opcji budżetu: poniżej progu i każdego pakietu. */
    public const Icon BUDGET_ICON = Icon::Wallet;
}
