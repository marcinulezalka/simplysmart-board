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

namespace Simplysmart\Board\Models;

use Simplysmart\Board\Models\Relations\BelongsToMailbox;
use Simplysmart\Polygon\Mail\Rules\MailboxRuleField;
use Simplysmart\Polygon\Mail\Rules\MailboxRuleMode;
use Simplysmart\Polygon\Models\DataModel;

/**
 * Reguła filtra skrzynki (`board_mailbox_filters`): pole wiadomości (`Polygon\Mail\Rules\MailboxRuleField`), tryb
 * (`Polygon\Mail\Rules\MailboxRuleMode` — biała lista `Include` albo czarna lista `Exclude`, która zawsze wygrywa)
 * i szukany fragment (`value`, dopasowanie bez rozróżniania wielkości liter). Skrzynka bez żadnej reguły `Include`
 * zakłada zgłoszenie z każdego nowego wątku (zachowanie sprzed filtrów) — reguła `Exclude`, która pasuje, zawsze go
 * blokuje, nawet gdy inna reguła też pasuje. Dopasowanie: `Polygon\Mail\Rules\MatchesMailboxRules`, wołane przez
 * Mail\Inbox\MatchMailboxFilters. Zapis i usuwanie: Http\Controllers\MailboxFilterController.
 *
 * @property int $mailbox_id
 * @property MailboxRuleField $field
 * @property MailboxRuleMode $mode
 * @property string $value
 */
final class MailboxFilter extends DataModel
{
    use BelongsToMailbox;

    public const string TABLE = 'board_mailbox_filters';

    public const string FIELD = 'field';

    public const string MODE = 'mode';

    public const string VALUE = 'value';

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true, self::MODE => 'include'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Mailbox::FOREIGN_KEY => 'integer',
            self::FIELD => MailboxRuleField::class,
            self::MODE => MailboxRuleMode::class,
            self::VALUE => 'string',
        ];
    }
}
