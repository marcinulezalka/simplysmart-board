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

use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Polygon\Mail\Imap\ImapMessage;
use Simplysmart\Polygon\Mail\Rules\MailboxRule;
use Simplysmart\Polygon\Mail\Rules\MatchesMailboxRules;

/**
 * Czy nowy wątek maila zakłada zgłoszenie automatycznie: bierze aktywne reguły skrzynki (`is_active` — pojęcie
 * board, polygon go nie zna) i oddaje dopasowanie wspólnemu mechanizmowi polygonu (`Polygon\Mail\Rules\MatchesMailboxRules`
 * — biała lista `Include`, czarna lista `Exclude`, która zawsze wygrywa; bez żadnej reguły `Include` — przepuszcza
 * wszystko, zachowanie sprzed filtrów).
 */
final readonly class MatchMailboxFilters
{
    public function __construct(
        private MatchesMailboxRules $matcher,
    ) {}

    public function matches(Mailbox $mailbox, ImapMessage $mail): bool
    {
        $filters = $mailbox->filters()->where('is_active', true)->get();

        $rules = [];

        foreach ($filters as $filter) {
            $rules[] = new MailboxRule($filter->field, $filter->mode, $filter->value);
        }

        return $this->matcher->matches($mail, $rules);
    }
}
