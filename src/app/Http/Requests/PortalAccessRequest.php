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

use Illuminate\Validation\Validator;
use Simplysmart\Polygon\Database\ColumnNames;

/**
 * Dostęp osoby klienta do portalu: klient organizacji (token), imię i nazwisko, adres e-mail konta portalu.
 */
final class PortalAccessRequest extends BoardFormRequest
{
    public const string CLIENT = 'client';

    public const string EMAIL = 'email';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            self::CLIENT => ['required', 'string'],
            ColumnNames::NAME => ['required', 'string', 'max:255'],
            self::EMAIL => ['required', 'string', 'email:rfc', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [self::CLIENT => text('board::portal.access.client'), ColumnNames::NAME => text('board::portal.access.name'), self::EMAIL => text('board::portal.access.email')];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled(self::CLIENT) && ! is_int($this->clientId())) {
                    $validator->errors()->add(self::CLIENT, text('board::portal.access.client_unknown'));
                }
            },
        ];
    }

    public function clientId(): int|false|null
    {
        return $this->records()->clientId($this->token(self::CLIENT));
    }
}
