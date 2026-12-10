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

use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Models\Concerns\IndexesEncryptedEmails;
use Simplysmart\Board\Models\Relations\BelongsToAuthor;
use Simplysmart\Board\Models\Relations\BelongsToTicket;
use Simplysmart\Polygon\Models\DataModel;

/**
 * Wiadomość wątku zgłoszenia (`board_ticket_messages`): kierunek (Enums\MessageDirection), autor z zespołu albo adres
 * nadawcy z zewnątrz (szyfrowany, wyszukiwany po indeksie `sender_email_hash` — Concerns\IndexesEncryptedEmails), treść (szyfrowana w bazie castem `encrypted` — APP_KEY), `message_id` maila (unikalny — wątek odpowiedzi i idempotencja importu poczty w etapie 6)
 * i chwila wysłania odpowiedzi mailem (null — niewysłana). `name` to początek treści.
 *
 * @property int $ticket_id
 * @property MessageDirection $direction
 * @property int|null $author_id
 * @property string|null $sender_email
 * @property string|null $sender_email_hash
 * @property string $body
 * @property string|null $message_id
 * @property \Carbon\CarbonImmutable|null $sent_at
 */
final class TicketMessage extends DataModel
{
    use BelongsToAuthor;
    use BelongsToTicket;
    use IndexesEncryptedEmails;

    public const string TABLE = 'board_ticket_messages';

    public const string DIRECTION = 'direction';

    public const string AUTHOR_ID = 'author_id';

    public const string SENDER_EMAIL = 'sender_email';

    public const string SENDER_EMAIL_HASH = 'sender_email_hash';

    public const string BODY = 'body';

    public const string MESSAGE_ID = 'message_id';

    public const string SENT_AT = 'sent_at';

    /** Najdłuższa wiadomość. */
    public const int BODY_MAX_LENGTH = 20000;

    protected $table = self::TABLE;

    public static function emailIndexes(): array
    {
        return [self::SENDER_EMAIL => self::SENDER_EMAIL_HASH];
    }

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Ticket::FOREIGN_KEY => 'integer',
            self::DIRECTION => MessageDirection::class,
            self::AUTHOR_ID => 'integer',
            self::SENDER_EMAIL => 'encrypted',
            self::SENDER_EMAIL_HASH => 'string',
            self::BODY => 'encrypted',
            self::MESSAGE_ID => 'string',
            self::SENT_AT => 'immutable_datetime',
        ];
    }
}
