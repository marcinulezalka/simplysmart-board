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

namespace Simplysmart\Board\Projects;

use Carbon\CarbonImmutable;
use Simplysmart\Board\Enums\ProjectStatus;

/**
 * Dane formularza projektu (Http\Requests\ProjectRequest → Projects\SaveProject): klient, opiekun, etap i kolejka zgłoszeń jako id
 * sprawdzone w organizacji, kwoty w groszach, zespół jako lista id kont strefy.
 */
final readonly class ProjectData
{
    /**
     * @param list<int> $memberIds
     */
    public function __construct(
        public string $name,
        public string $code,
        public ProjectStatus $status,
        public ?int $clientId = null,
        public ?int $stageId = null,
        public ?int $managerId = null,
        public ?int $queueId = null,
        public ?CarbonImmutable $startsOn = null,
        public ?CarbonImmutable $dueOn = null,
        public ?int $budget = null,
        public ?int $hourlyRate = null,
        public ?string $description = null,
        public array $memberIds = [],
    ) {}
}
