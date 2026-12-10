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

namespace Simplysmart\Board\Enums;

/**
 * Ikony interfejsu strefy `board` — Fluent UI System Icons (MIT, `resources/icons/LICENSE-fluent`), wycinek zestawu
 * w `resources/icons/fluent.json`. Nowa ikona: przypadek tutaj, potem `php artisan polygon:icons:subset` z wszystkimi
 * ikonami enuma (komenda zastępuje cały plik). Widoki: `<x-board::icon :icon="Icon::Home" />`.
 */
enum Icon: string
{
    case Home = 'home-20-regular';
    case Projects = 'briefcase-20-regular';
    case Tickets = 'chat-multiple-20-regular';
    case Time = 'clock-20-regular';
    case Clients = 'people-20-regular';
    case Vault = 'shield-keyhole-20-regular';
    case Settings = 'settings-20-regular';
    case Mail = 'mail-20-regular';
    case SignIn = 'arrow-enter-20-regular';
    case SignOut = 'sign-out-20-regular';
    case Search = 'search-20-regular';
    case Back = 'arrow-left-20-regular';
    case Menu = 'navigation-20-regular';
    case Chevron = 'chevron-right-12-regular';
    case Close = 'dismiss-20-regular';
    case Key = 'key-20-regular';
    case Send = 'send-20-regular';
    case Lock = 'lock-closed-20-regular';
    case Success = 'checkmark-circle-20-regular';
    case Error = 'error-circle-20-regular';
    case Add = 'add-20-regular';
    case Edit = 'edit-20-regular';
    case Save = 'save-20-regular';
    case Check = 'checkmark-20-regular';
    case Undo = 'arrow-undo-20-regular';
    case Person = 'person-20-regular';
    case Play = 'play-20-regular';
    case Stop = 'stop-20-regular';
    case Delete = 'delete-20-regular';
    case Copy = 'copy-20-regular';
    case Warning = 'warning-20-regular';
    case PlugDisconnected = 'plug-disconnected-20-regular';
    case Question = 'question-circle-20-regular';
    case Headset = 'headset-20-regular';
    case Code = 'code-20-regular';
    case Wrench = 'wrench-20-regular';
    case PlugConnected = 'plug-connected-20-regular';
    case Lightbulb = 'lightbulb-20-regular';
    case Gauge = 'gauge-20-regular';
    case Calendar = 'calendar-20-regular';
    case Cart = 'cart-20-regular';
    case ArrowRight = 'arrow-right-20-regular';

    /** Prefiks zestawu Iconify. */
    public const string SET = 'fluent';
}
