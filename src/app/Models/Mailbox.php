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
use Simplysmart\Board\Models\Relations\BelongsToQueue;
use Simplysmart\Board\Models\Relations\HasMailboxFilters;
use Simplysmart\Polygon\Enums\MailEncryption;
use Simplysmart\Polygon\Mail\Imap\ImapSettings;
use Simplysmart\Polygon\Models\ImapMailbox;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Models\Relations\BelongsToOrganization;

/**
 * Skrzynka IMAP organizacji (`board_mailboxes`, jedna na organizację): pola połączenia z Models\ImapMailbox
 * polygonu (hasło szyfrowane i ukryte, `imapSettings()`), szyfrowanie z enuma polygonu (wymagane — klient IMAP polygonu
 * nie łączy się bez niego), katalog archiwum (przetworzone wiadomości zawsze przenoszone tam ze skrzynki; pusty — `DEFAULT_ARCHIVE_FOLDER`), kolejka nowych zgłoszeń, ostatnia synchronizacja i ostatni błąd. Reguły filtra
 * (`filters()`, Polygon\Mail\Rules\MailboxRuleField/MailboxRuleMode) decydują, który nowy wątek zakłada zgłoszenie —
 * reguła `Exclude`, która pasuje, zawsze blokuje; bez reguł `Include` zakłada każdy (Mail\Inbox\MatchMailboxFilters);
 * każdy nowy wątek trafia też do dziennika Models\InboxEntry.
 * Nazwą jest adres skrzynki.
 *
 * @property int $organization_id
 * @property int $queue_id
 * @property MailEncryption|null $encryption
 * @property string|null $archive_folder
 * @property CarbonImmutable|null $last_synced_at
 * @property string|null $last_error
 * @property-read TicketQueue|null $queue
 */
final class Mailbox extends ImapMailbox
{
    use BelongsToOrganization;
    use BelongsToQueue;
    use HasMailboxFilters;

    public const string TABLE = 'board_mailboxes';

    public const string FOREIGN_KEY = 'mailbox_id';

    public const string LAST_SYNCED_AT = 'last_synced_at';

    public const string LAST_ERROR = 'last_error';

    public const string ARCHIVE_FOLDER = 'archive_folder';

    /** Folder archiwum, gdy skrzynka nie ma własnego (`archiveFolder()`). */
    public const string DEFAULT_ARCHIVE_FOLDER = 'Archiwum';

    /** Najdłuższy zapisany komunikat błędu (`last_error`). */
    public const int ERROR_LENGTH = 500;

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true, self::ENCRYPTION => 'ssl', self::PORT => ImapSettings::SSL_PORT, self::FOLDER => ImapSettings::DEFAULT_FOLDER];

    /** Folder, do którego synchronizacja przenosi przetworzone wiadomości: własny skrzynki albo `DEFAULT_ARCHIVE_FOLDER`. */
    public function archiveFolder(): string
    {
        $folder = trim($this->archive_folder ?? '');

        return $folder === '' ? self::DEFAULT_ARCHIVE_FOLDER : $folder;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            ...parent::casts(),
            Organization::FOREIGN_KEY => 'integer',
            TicketQueue::FOREIGN_KEY => 'integer',
            self::ENCRYPTION => MailEncryption::class,
            self::ARCHIVE_FOLDER => 'string',
            self::LAST_SYNCED_AT => 'immutable_datetime',
            self::LAST_ERROR => 'string',
        ];
    }
}
