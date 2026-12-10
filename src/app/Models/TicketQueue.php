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

use Simplysmart\Board\Enums\QueueSource;
use Simplysmart\Board\Enums\SlaClock;
use Simplysmart\Polygon\Models\DataModel;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Models\Relations\BelongsToOrganization;

/**
 * Kolejka zgłoszeń organizacji (`board_queues`): nazwa, źródło, czasy SLA w minutach (pierwsza odpowiedź
 * i rozwiązanie; null — bez terminu) i zegar SLA (Enums\SlaClock). Zapis: Tickets\SaveQueue.
 *
 * @property int $organization_id
 * @property QueueSource $source
 * @property int|null $sla_response_minutes
 * @property int|null $sla_resolve_minutes
 * @property SlaClock $sla_clock
 */
final class TicketQueue extends DataModel
{
    use BelongsToOrganization;

    public const string TABLE = 'board_queues';

    public const string FOREIGN_KEY = 'queue_id';

    public const string SOURCE = 'source';

    public const string SLA_RESPONSE_MINUTES = 'sla_response_minutes';

    public const string SLA_RESOLVE_MINUTES = 'sla_resolve_minutes';

    public const string SLA_CLOCK = 'sla_clock';

    /** Najdłuższy czas SLA w godzinach (30 dni). */
    public const int SLA_MAX_HOURS = 720;

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = ['is_active' => true, self::SOURCE => 'manual', self::SLA_CLOCK => 'business'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Organization::FOREIGN_KEY => 'integer',
            self::SOURCE => QueueSource::class,
            self::SLA_RESPONSE_MINUTES => 'integer',
            self::SLA_RESOLVE_MINUTES => 'integer',
            self::SLA_CLOCK => SlaClock::class,
        ];
    }
}
