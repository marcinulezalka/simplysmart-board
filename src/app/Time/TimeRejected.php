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

namespace Simplysmart\Board\Time;

use Simplysmart\Polygon\Validation\FieldRejected;

/**
 * Zmiana czasu odrzucona regułą dziedziny (np. koniec przed początkiem) — błąd przy polu formularza.
 */
final class TimeRejected extends FieldRejected {}
