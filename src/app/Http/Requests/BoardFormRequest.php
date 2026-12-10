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

namespace Simplysmart\Board\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Simplysmart\Polygon\Http\RequestInput;

/**
 * Formularz strefy board: rekordy organizacji wskazane w polach (Http\Requests\TeamRecords — jedno miejsce
 * rozwiązywania tokenów i sprawdzania zespołu) oraz odczyt pól id i tokenów.
 */
abstract class BoardFormRequest extends FormRequest
{
    protected function records(): TeamRecords
    {
        return $this->container->make(TeamRecords::class);
    }

    /**
     * Token z pola; puste pole — null.
     */
    protected function token(string $field): ?string
    {
        return RequestInput::text($this, $field);
    }

    /**
     * Id z pola liczbowego; puste pole — null.
     */
    protected function optionalId(string $field): ?int
    {
        return $this->filled($field) ? $this->integer($field) : null;
    }
}
