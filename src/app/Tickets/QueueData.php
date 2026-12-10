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

namespace Simplysmart\Board\Tickets;

use Simplysmart\Board\Enums\QueueSource;
use Simplysmart\Board\Enums\SlaClock;

/**
 * Dane kolejki zgłoszeń (Http\Requests\QueueRequest → Tickets\SaveQueue): czasy SLA w minutach (null — bez terminu).
 */
final readonly class QueueData
{
    public function __construct(
        public string $name,
        public QueueSource $source,
        public SlaClock $clock,
        public ?int $responseMinutes = null,
        public ?int $resolveMinutes = null,
        public bool $active = true,
    ) {}
}
