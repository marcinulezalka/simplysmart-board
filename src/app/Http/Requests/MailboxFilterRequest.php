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
use Illuminate\Validation\Rule;
use Simplysmart\Board\Enums\MailboxFilterField;
use Simplysmart\Board\Models\MailboxFilter;
use Simplysmart\Polygon\Http\RequestInput;

/**
 * Reguła filtra skrzynki: pole wiadomości i szukany fragment.
 */
final class MailboxFilterRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            MailboxFilter::FIELD => ['required', Rule::enum(MailboxFilterField::class)],
            MailboxFilter::VALUE => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $model = 'board::' . MailboxFilter::class;

        return [
            MailboxFilter::FIELD => text_data($model, MailboxFilter::FIELD),
            MailboxFilter::VALUE => text_data($model, MailboxFilter::VALUE),
        ];
    }

    public function field(): MailboxFilterField
    {
        return MailboxFilterField::from($this->string(MailboxFilter::FIELD)->value());
    }

    public function value(): string
    {
        return RequestInput::required($this, MailboxFilter::VALUE);
    }
}
