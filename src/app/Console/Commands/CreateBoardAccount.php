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

namespace Simplysmart\Board\Console\Commands;

use Simplysmart\Board\Providers\BoardServiceProvider;
use Simplysmart\Polygon\Console\Commands\CreateZoneAccountCommand;

/**
 * Zakłada konto członka zespołu: `board:account:create {email} {name} [--role=*] [--organization=*] [--skip-existing]`.
 */
final class CreateBoardAccount extends CreateZoneAccountCommand
{
    protected $name = 'board:account:create';

    protected $description = 'Zakłada konto członka zespołu (strefa board)';

    protected function zoneName(): string
    {
        return BoardServiceProvider::ZONE;
    }
}
