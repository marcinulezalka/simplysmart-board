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
use Simplysmart\Board\Models\ProjectNote;

/**
 * Nowa notatka projektu.
 */
final class ProjectNoteRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [ProjectNote::BODY => ['required', 'string', 'max:' . ProjectNote::BODY_MAX_LENGTH]];
    }
}
