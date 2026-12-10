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

/**
 * Godziny segmentu czasu („HH:MM”): początek zawsze, koniec dla zatrzymanego segmentu.
 */
final class TimeSegmentRequest extends FormRequest
{
    public const string FROM = 'from';

    public const string TO = 'to';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            self::FROM => ['required', 'date_format:H:i'],
            self::TO => ['nullable', 'date_format:H:i'],
        ];
    }

    public function from(): string
    {
        return $this->string(self::FROM)->value();
    }

    public function to(): ?string
    {
        return $this->filled(self::TO) ? $this->string(self::TO)->value() : null;
    }
}
