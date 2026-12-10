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

use RuntimeException;

/** Landing nie ma organizacji, do której trafiają zgłoszenia z formularza dopasowania (`BOARD_LANDING_ORGANIZATION`). */
final class LandingNotConfigured extends RuntimeException {}
