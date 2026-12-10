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
use Illuminate\Validation\Validator;
use Simplysmart\Board\Http\Requests\Concerns\ResolvesTeamRecords;
use Simplysmart\Board\Models\Ticket;

/**
 * Przypisanie zgłoszenia osobie z zespołu organizacji (puste pole zdejmuje przypisanie).
 */
final class AssignTicketRequest extends FormRequest
{
    use ResolvesTeamRecords;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [Ticket::ASSIGNEE_ID => ['nullable', 'integer']];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->inTeam(array_filter([$this->assigneeId()]))) {
                    $validator->errors()->add(Ticket::ASSIGNEE_ID, text('board::projects.member_unknown'));
                }
            },
        ];
    }

    public function assigneeId(): ?int
    {
        return $this->optionalId(Ticket::ASSIGNEE_ID);
    }
}
