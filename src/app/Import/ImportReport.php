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

namespace Simplysmart\Board\Import;

/**
 * Wynik importu danych startowych: liczby utworzonych klientów i projektów, projekty pominięte (kod już jest)
 * i błędy wierszy (numer wiersza => komunikat).
 */
final class ImportReport
{
    public int $clientsCreated = 0;

    public int $projectsCreated = 0;

    public int $projectsSkipped = 0;

    /** @var array<int, string> */
    public array $errors = [];
}
