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
use Simplysmart\Polygon\Mail\Imap\ImapSettings;
use Simplysmart\Board\Models\Relations\BelongsToQueue;
use Simplysmart\Polygon\Models\DataModel;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Models\Relations\BelongsToOrganization;

/**
 * Skrzynka IMAP organizacji (`board_mailboxes`, jedna na organizację): host, port, szyfrowanie, login, hasło
 * (cast `encrypted`, ukryte w serializacji), szyfrowanie z enuma polygonu (wymagane — klient IMAP polygonu nie łączy się bez niego), folder,
 * katalog archiwum (opcjonalny: przetworzone wiadomości przenoszone tam ze skrzynki), kolejka nowych zgłoszeń, ostatnia synchronizacja i ostatni błąd.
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
 * @property string|null $archive_folder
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

    public const string ARCHIVE_FOLDER = 'archive_folder';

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
    protected $attributes = ['is_active' => true, self::ENCRYPTION => 'ssl', self::PORT => ImapSettings::SSL_PORT, self::FOLDER => ImapSettings::DEFAULT_FOLDER];

    /**
     * Dane połączenia dla Contracts\ImapClient polygonu.
     */
    public function imapSettings(): ImapSettings
    {
        return new ImapSettings($this->host, $this->port, $this->encryption, $this->username, $this->password, $this->folder);
    }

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
            self::ARCHIVE_FOLDER => 'string',
            self::LAST_SYNCED_AT => 'immutable_datetime',
            self::LAST_ERROR => 'string',
        ];
    }
}
