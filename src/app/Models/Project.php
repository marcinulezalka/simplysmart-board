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

use Simplysmart\Board\Enums\ProjectStatus;
use Simplysmart\Board\Models\Relations\BelongsToClient;
use Simplysmart\Board\Models\Relations\BelongsToManager;
use Simplysmart\Board\Models\Relations\BelongsToQueue;
use Simplysmart\Board\Models\Relations\BelongsToStage;
use Simplysmart\Board\Models\Relations\HasMilestones;
use Simplysmart\Board\Models\Relations\HasProjectMembers;
use Simplysmart\Board\Models\Relations\HasProjectNotes;
use Simplysmart\Board\Models\Relations\HasTickets;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\DataModel;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Models\Relations\BelongsToOrganization;

/**
 * Projekt klienta (`board_projects`): organizacja, klient (kontrahent polygonu, opcjonalny — projekt wewnętrzny),
 * kod unikalny w organizacji (np. WEB-142), etap ze słownika, opiekun (konto strefy), terminy, budżet i stawka
 * godzinowa w groszach, kolejka zgłoszeń projektu (domyślna dla jego zgłoszeń), opis. `status` to stan projektu (Enums\ProjectStatus), nie stan wiersza polygonu. Zapis:
 * Projects\SaveProject; odczyt: Queries\ProjectList.
 *
 * @property int $organization_id
 * @property int|null $contractor_id
 * @property string $code
 * @property int|null $stage_id
 * @property int|null $manager_id
 * @property int|null $queue_id
 * @property \Carbon\CarbonImmutable|null $starts_on
 * @property \Carbon\CarbonImmutable|null $due_on
 * @property int|null $budget
 * @property int|null $hourly_rate
 * @property string|null $description
 * @property ProjectStatus $status
 */
final class Project extends DataModel
{
    use BelongsToClient;
    use BelongsToManager;
    use BelongsToOrganization;
    use BelongsToQueue;
    use BelongsToStage;
    use HasMilestones;
    use HasProjectMembers;
    use HasProjectNotes;
    use HasTickets;

    public const string TABLE = 'board_projects';

    public const string FOREIGN_KEY = 'project_id';

    public const string CODE = 'code';

    public const string MANAGER_ID = 'manager_id';

    public const string STARTS_ON = 'starts_on';

    public const string DUE_ON = 'due_on';

    public const string BUDGET = 'budget';

    public const string HOURLY_RATE = 'hourly_rate';

    public const string DESCRIPTION = 'description';

    /** Najdłuższy kod projektu. */
    public const int CODE_MAX_LENGTH = 20;

    protected $table = self::TABLE;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [ColumnNames::STATUS => 'draft', ColumnNames::IS_ACTIVE => true];

    public function usesRecordStatus(): bool
    {
        return false;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Organization::FOREIGN_KEY => 'integer',
            'contractor_id' => 'integer',
            self::CODE => 'string',
            ProjectStage::FOREIGN_KEY => 'integer',
            self::MANAGER_ID => 'integer',
            TicketQueue::FOREIGN_KEY => 'integer',
            self::STARTS_ON => 'immutable_date',
            self::DUE_ON => 'immutable_date',
            self::BUDGET => 'integer',
            self::HOURLY_RATE => 'integer',
            self::DESCRIPTION => 'string',
            ColumnNames::STATUS => ProjectStatus::class,
        ];
    }
}
