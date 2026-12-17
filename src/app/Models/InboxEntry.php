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

use Carbon\CarbonImmutable;
use Simplysmart\Board\Models\Concerns\IndexesEncryptedEmails;
use Simplysmart\Board\Models\Relations\BelongsToMailbox;
use Simplysmart\Board\Models\Relations\BelongsToTicket;
use Simplysmart\Polygon\Models\DataModel;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Models\Relations\BelongsToOrganization;

/**
 * Wątek przychodzący ze skrzynki zarejestrowany w dzienniku Inbox (`board_inbox_entries`, numer wyświetlany jako
 * INB-2041): każdy nowy wątek maila (nie odpowiedź w istniejącym zgłoszeniu — ta dopisuje się od razu do wątku
 * zgłoszenia, z pominięciem filtrów i dziennika) trafia tu, a `ticket_id` mówi, czy dopasował regułę filtra skrzynki
 * i założył zgłoszenie automatycznie, czy czeka na ręczną decyzję (Inbox\RegisterInboxEntry) —
 * null: czeka. Nadawca szyfrowany, wyszukiwany po indeksie `sender_email_hash` (Concerns\IndexesEncryptedEmails);
 * treść szyfrowana castem `encrypted`. Zapis: Mail\Inbox\ImportIncomingMail. Odczyt: Queries\InboxList.
 *
 * @property int $organization_id
 * @property int $mailbox_id
 * @property int $number
 * @property int|null $ticket_id
 * @property string|null $sender_email
 * @property string|null $sender_email_hash
 * @property string $subject
 * @property string $body
 * @property string|null $message_id
 * @property CarbonImmutable|null $received_at
 */
final class InboxEntry extends DataModel
{
    use BelongsToMailbox;
    use BelongsToOrganization;
    use BelongsToTicket;
    use IndexesEncryptedEmails;

    public const string TABLE = 'board_inbox_entries';

    public const string NUMBER = 'number';

    public const string SENDER_EMAIL = 'sender_email';

    public const string SENDER_EMAIL_HASH = 'sender_email_hash';

    public const string SUBJECT = 'subject';

    public const string BODY = 'body';

    public const string MESSAGE_ID = 'message_id';

    public const string RECEIVED_AT = 'received_at';

    /** Prefiks numeru wpisu Inbox na ekranach. */
    public const string NUMBER_PREFIX = 'INB-';

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true];

    public static function emailIndexes(): array
    {
        return [self::SENDER_EMAIL => self::SENDER_EMAIL_HASH];
    }

    /** Numer do wyświetlenia (INB-2041). */
    public function reference(): string
    {
        return self::NUMBER_PREFIX . $this->number;
    }

    /** Zgłoszenie już założone — automatycznie albo ręcznie. */
    public function isRegistered(): bool
    {
        return $this->ticket_id !== null;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Organization::FOREIGN_KEY => 'integer',
            Mailbox::FOREIGN_KEY => 'integer',
            self::NUMBER => 'integer',
            Ticket::FOREIGN_KEY => 'integer',
            self::SENDER_EMAIL => 'encrypted',
            self::SENDER_EMAIL_HASH => 'string',
            self::SUBJECT => 'string',
            self::BODY => 'encrypted',
            self::MESSAGE_ID => 'string',
            self::RECEIVED_AT => 'immutable_datetime',
        ];
    }
}
