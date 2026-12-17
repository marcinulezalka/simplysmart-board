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

use Illuminate\Support\Str;
use Simplysmart\Board\Enums\MailboxFilterField;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\MailboxFilter;
use Simplysmart\Polygon\Mail\Imap\ImapMessage;

/**
 * Czy nowy wątek maila zakłada zgłoszenie automatycznie: skrzynka bez żadnej reguły przepuszcza każdy (zachowanie
 * sprzed filtrów); z regułami wystarczy dopasowanie jednej aktywnej (logika OR) — fragment reguły (`value`) szukany
 * bez rozróżniania wielkości liter w polu, które wskazuje (Enums\MailboxFilterField): adres nadawcy, temat albo
 * którykolwiek adres odbiorcy (nagłówek `To`).
 */
final readonly class MatchMailboxFilters
{
    public function matches(Mailbox $mailbox, ImapMessage $mail): bool
    {
        $filters = $mailbox->filters()->where('is_active', true)->get();

        if ($filters->isEmpty()) {
            return true;
        }

        foreach ($filters as $filter) {
            if ($this->ruleMatches($filter, $mail)) {
                return true;
            }
        }

        return false;
    }

    private function ruleMatches(MailboxFilter $filter, ImapMessage $mail): bool
    {
        $needle = trim($filter->value);

        if ($needle === '') {
            return false;
        }

        foreach ($this->haystacks($filter->field, $mail) as $haystack) {
            if (Str::contains($haystack, $needle, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<string>
     */
    private function haystacks(MailboxFilterField $field, ImapMessage $mail): array
    {
        return match ($field) {
            MailboxFilterField::Sender => [$mail->fromEmail],
            MailboxFilterField::Subject => [$mail->subject],
            MailboxFilterField::Recipient => $mail->toEmails,
        };
    }
}
