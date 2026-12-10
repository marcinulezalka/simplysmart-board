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

namespace Simplysmart\Board\Mail\Inbox;

use RuntimeException;

/**
 * Skrzynka IMAP nieosiągalna: host poza siecią publiczną, błąd połączenia, logowania albo brak folderu. Komunikat
 * trafia do `board_mailboxes.last_error` i na ekran „Integracja poczty”.
 */
final class MailboxUnavailable extends RuntimeException {}
