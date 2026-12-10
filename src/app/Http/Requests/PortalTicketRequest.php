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
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Polygon\Database\ColumnNames;

/**
 * Zgłoszenie z portalu klienta: temat, opis i opcjonalnie projekt klienta (token sprawdza kontroler przez
 * Portal\PortalTickets).
 */
final class PortalTicketRequest extends FormRequest
{
    public const string PROJECT = 'project';

    public const string BODY = 'body';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ColumnNames::NAME => ['required', 'string', 'max:255'],
            self::BODY => ['required', 'string', 'max:' . TicketMessage::BODY_MAX_LENGTH],
            self::PROJECT => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [ColumnNames::NAME => text('board::portal.subject'), self::BODY => text('board::portal.body')];
    }
}
