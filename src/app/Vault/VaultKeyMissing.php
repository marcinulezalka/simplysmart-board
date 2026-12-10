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

namespace Simplysmart\Board\Vault;

use RuntimeException;

/**
 * Sejf bez klucza `BOARD_VAULT_KEY` (albo z kluczem w złym formacie) — wpisów nie da się zapisać ani odsłonić.
 */
final class VaultKeyMissing extends RuntimeException {}
