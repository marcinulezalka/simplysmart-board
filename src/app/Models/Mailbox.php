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
use Simplysmart\Polygon\Enums\MailEncryption;
use Simplysmart\Board\Models\Relations\BelongsToQueue;
use Simplysmart\Polygon\Models\DataModel;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Models\Relations\BelongsToOrganization;

/**
 * Skrzynka IMAP organizacji (`board_mailboxes`, jedna na organizację): host, port, szyfrowanie, login, hasło
 * (cast `encrypted`, ukryte w serializacji), szyfrowanie z enuma polygonu (null — bez szyfrowania), folder, kolejka nowych zgłoszeń, ostatnia synchronizacja i ostatni błąd.
 * Nazwą jest adres skrzynki.
 *
 * @property int $organization_id
 * @property int $queue_id
 * @property string $host
 * @property int $port
 * @property MailEncryption|null $encryption
 * @property string $username
 * @property string $password
 * @property string $folder
 * @property CarbonImmutable|null $last_synced_at
 * @property string|null $last_error
 * @property-read TicketQueue|null $queue
 */
final class Mailbox extends DataModel
{
    use BelongsToOrganization;
    use BelongsToQueue;

    public const string TABLE = 'board_mailboxes';

    public const string HOST = 'host';

    public const string PORT = 'port';

    public const string ENCRYPTION = 'encryption';

    public const string USERNAME = 'username';

    public const string PASSWORD = 'password';

    public const string FOLDER = 'folder';

    public const string LAST_SYNCED_AT = 'last_synced_at';

    public const string LAST_ERROR = 'last_error';

    public const string DEFAULT_FOLDER = 'INBOX';

    /** Port IMAP po SSL/TLS (domyślny). */
    public const int SSL_PORT = 993;

    /** Najdłuższy zapisany komunikat błędu (`last_error`). */
    public const int ERROR_LENGTH = 500;

    protected $table = self::TABLE;

    /**
     * @var list<string>
     */
    protected $hidden = [self::PASSWORD];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true, self::ENCRYPTION => 'ssl', self::PORT => self::SSL_PORT, self::FOLDER => self::DEFAULT_FOLDER];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Organization::FOREIGN_KEY => 'integer',
            TicketQueue::FOREIGN_KEY => 'integer',
            self::HOST => 'string',
            self::PORT => 'integer',
            self::ENCRYPTION => MailEncryption::class,
            self::USERNAME => 'string',
            self::PASSWORD => 'encrypted',
            self::FOLDER => 'string',
            self::LAST_SYNCED_AT => 'immutable_datetime',
            self::LAST_ERROR => 'string',
        ];
    }
}
