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

namespace Simplysmart\Board\Projects;

use Simplysmart\Polygon\Validation\FieldRejected;

/**
 * Zapis projektu odrzucony przez regułę domeny (np. kod zajęty w organizacji) — błąd przy polu formularza.
 */
final class ProjectRejected extends FieldRejected {}
