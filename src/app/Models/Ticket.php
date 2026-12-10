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

use Simplysmart\Board\Enums\TicketPriority;
use Simplysmart\Board\Enums\TicketStatus;
use Simplysmart\Board\Models\Concerns\IndexesEncryptedEmails;
use Simplysmart\Board\Models\Relations\BelongsToAssignee;
use Simplysmart\Board\Models\Relations\BelongsToClient;
use Simplysmart\Board\Models\Relations\BelongsToProject;
use Simplysmart\Board\Models\Relations\BelongsToQueue;
use Simplysmart\Board\Models\Relations\HasTicketMessages;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\DataModel;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Models\Relations\BelongsToOrganization;

/**
 * Zgłoszenie serwisowe (`board_tickets`): `name` to temat, `number` kolejny numer w organizacji (wyświetlany jako
 * ZG-2041, niepowtarzany po usunięciu), klient i projekt (opcjonalne), kolejka, priorytet, osoba przypisana, adres
 * zgłaszającego (odbiorca odpowiedzi; szyfrowany, wyszukiwany po indeksie `requester_email_hash` — Concerns\IndexesEncryptedEmails), termin SLA rozwiązania, chwila pierwszej odpowiedzi i rozwiązania. `status`
 * to stan zgłoszenia (Enums\TicketStatus). Zapis: Tickets\OpenTicket, Tickets\TicketWorkflow, Tickets\TicketReplies;
 * odczyt: Queries\TicketList.
 *
 * @property int $organization_id
 * @property int $number
 * @property int|null $contractor_id
 * @property int|null $project_id
 * @property int|null $queue_id
 * @property TicketPriority $priority
 * @property int|null $assignee_id
 * @property string|null $requester_email
 * @property string|null $requester_email_hash
 * @property \Carbon\CarbonImmutable|null $sla_due_at
 * @property \Carbon\CarbonImmutable|null $first_response_at
 * @property \Carbon\CarbonImmutable|null $resolved_at
 * @property TicketStatus $status
 */
final class Ticket extends DataModel
{
    use BelongsToAssignee;
    use BelongsToClient;
    use BelongsToOrganization;
    use BelongsToProject;
    use BelongsToQueue;
    use HasTicketMessages;
    use IndexesEncryptedEmails;

    public const string TABLE = 'board_tickets';

    public const string FOREIGN_KEY = 'ticket_id';

    public const string NUMBER = 'number';

    public const string PRIORITY = 'priority';

    public const string ASSIGNEE_ID = 'assignee_id';

    public const string REQUESTER_EMAIL = 'requester_email';

    public const string REQUESTER_EMAIL_HASH = 'requester_email_hash';

    public const string SLA_DUE_AT = 'sla_due_at';

    public const string FIRST_RESPONSE_AT = 'first_response_at';

    public const string RESOLVED_AT = 'resolved_at';

    /** Prefiks numeru zgłoszenia na ekranach i w temacie maila. */
    public const string NUMBER_PREFIX = 'ZG-';

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [ColumnNames::STATUS => 'new', self::PRIORITY => 'normal', ColumnNames::IS_ACTIVE => true];

    public function usesRecordStatus(): bool
    {
        return false;
    }

    /**
     * Numer do wyświetlenia (ZG-2041).
     */
    public static function emailIndexes(): array
    {
        return [self::REQUESTER_EMAIL => self::REQUESTER_EMAIL_HASH];
    }

    public function reference(): string
    {
        return self::NUMBER_PREFIX . $this->number;
    }

    public function isResolved(): bool
    {
        return $this->status === TicketStatus::Resolved;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Organization::FOREIGN_KEY => 'integer',
            self::NUMBER => 'integer',
            'contractor_id' => 'integer',
            Project::FOREIGN_KEY => 'integer',
            TicketQueue::FOREIGN_KEY => 'integer',
            self::PRIORITY => TicketPriority::class,
            self::ASSIGNEE_ID => 'integer',
            self::REQUESTER_EMAIL => 'encrypted',
            self::REQUESTER_EMAIL_HASH => 'string',
            self::SLA_DUE_AT => 'immutable_datetime',
            self::FIRST_RESPONSE_AT => 'immutable_datetime',
            self::RESOLVED_AT => 'immutable_datetime',
            ColumnNames::STATUS => TicketStatus::class,
        ];
    }
}
