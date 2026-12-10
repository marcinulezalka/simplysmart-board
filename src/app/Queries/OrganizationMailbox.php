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

namespace Simplysmart\Board\Queries;

use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Polygon\Models\Organization;

/**
 * Skrzynka IMAP organizacji (jedna na organizację); null — organizacja bez integracji poczty.
 */
final readonly class OrganizationMailbox
{
    public function of(Organization $organization): ?Mailbox
    {
        return Mailbox::query()->where(Organization::FOREIGN_KEY, $organization->id)->first();
    }
}
