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
use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Models\TicketMessage;

/**
 * Wiadomość zespołu w wątku zgłoszenia: odpowiedź do zgłaszającego (`outgoing`) albo notatka wewnętrzna (`note`).
 */
final class TicketMessageRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            TicketMessage::BODY => ['required', 'string', 'max:' . TicketMessage::BODY_MAX_LENGTH],
            TicketMessage::DIRECTION => ['required', Rule::in([MessageDirection::Outgoing->value, MessageDirection::Note->value])],
        ];
    }

    public function direction(): MessageDirection
    {
        return MessageDirection::tryFrom($this->string(TicketMessage::DIRECTION)->value()) ?? MessageDirection::Note;
    }
}
