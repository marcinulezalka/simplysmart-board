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

return [
    'queues' => [
        'title' => 'Kolejki zgłoszeń',
        'empty' => 'Brak kolejek. Zgłoszenia bez kolejki nie mają terminu SLA.',
        'new' => 'Nowa kolejka',
        'edit' => 'Edytuj kolejkę',
        'save' => 'Zapisz kolejkę',
        'created' => 'Kolejka dodana.',
        'updated' => 'Kolejka zapisana.',
        'hours' => 'Czas w godzinach; puste pole — bez terminu.',
        'active' => 'Kolejka aktywna (dostępna w formularzach)',
        'inactive' => 'Nieaktywna',
        'sla_value' => ':response / :resolve',
    ],
];
