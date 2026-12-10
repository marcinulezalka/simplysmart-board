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
 * Szyfrowanie połączenia IMAP skrzynki (kolumna `encryption` tabeli `board_mailboxes`): SSL/TLS od początku
 * (port 993), STARTTLS (port 143) albo bez szyfrowania. Etykiety: `board::enums.mail_encryption.*`.
 */
enum MailEncryption: string
{
    case Ssl = 'ssl';
    case StartTls = 'tls';
    case None = 'none';

    public function label(): string
    {
        return text('board::enums.mail_encryption.' . $this->value);
    }

    /**
     * Port IMAP domyślny dla szyfrowania.
     */
    public function defaultPort(): int
    {
        return $this === self::Ssl ? 993 : 143;
    }
}
