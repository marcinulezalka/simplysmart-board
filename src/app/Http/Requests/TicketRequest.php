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
use Illuminate\Validation\Validator;
use Simplysmart\Board\Enums\TicketPriority;
use Simplysmart\Board\Http\Requests\Concerns\ResolvesTeamRecords;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Tickets\TicketData;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Http\RequestInput;
use Simplysmart\Polygon\Models\Organization;

/**
 * Nowe zgłoszenie (C4 „Nowe zgłoszenie”): temat, treść, priorytet, klient i projekt (tokeny), kolejka, osoba
 * przypisana i adres zgłaszającego — wszystko sprawdzane w organizacji kontekstu.
 */
final class TicketRequest extends FormRequest
{
    use ResolvesTeamRecords;

    public const string CLIENT = 'client';

    public const string PROJECT = 'project';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ColumnNames::NAME => ['required', 'string', 'max:255'],
            TicketMessage::BODY => ['required', 'string', 'max:' . TicketMessage::BODY_MAX_LENGTH],
            Ticket::PRIORITY => ['required', Rule::enum(TicketPriority::class)],
            self::CLIENT => ['nullable', 'string'],
            self::PROJECT => ['nullable', 'string'],
            TicketQueue::FOREIGN_KEY => ['nullable', 'integer', Rule::exists(TicketQueue::TABLE, ColumnNames::ID)->where(Organization::FOREIGN_KEY, $this->context()->organization()->id)->where(ColumnNames::IS_ACTIVE, true)->whereNull(ColumnNames::DELETED_AT)],
            Ticket::ASSIGNEE_ID => ['nullable', 'integer'],
            Ticket::REQUESTER_EMAIL => ['nullable', 'email', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $model = 'board::' . Ticket::class;

        return [
            ColumnNames::NAME => text_data($model, ColumnNames::NAME),
            TicketMessage::BODY => text_data('board::' . TicketMessage::class, TicketMessage::BODY),
            Ticket::REQUESTER_EMAIL => text_data($model, Ticket::REQUESTER_EMAIL),
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->clientIdFrom(self::CLIENT) === false) {
                    $validator->errors()->add(self::CLIENT, text('board::projects.client_unknown'));
                }

                if ($this->projectFrom(self::PROJECT) === false) {
                    $validator->errors()->add(self::PROJECT, text('board::tickets.project_unknown'));
                }

                if (! $this->inTeam(array_filter([$this->optionalId(Ticket::ASSIGNEE_ID)]))) {
                    $validator->errors()->add(Ticket::ASSIGNEE_ID, text('board::projects.member_unknown'));
                }
            },
        ];
    }

    public function toTicketData(): TicketData
    {
        $clientId = $this->clientIdFrom(self::CLIENT);
        $project = $this->projectFrom(self::PROJECT);

        return new TicketData(
            subject: RequestInput::required($this, ColumnNames::NAME),
            body: RequestInput::required($this, TicketMessage::BODY),
            priority: TicketPriority::tryFrom($this->string(Ticket::PRIORITY)->value()) ?? TicketPriority::Normal,
            clientId: is_int($clientId) ? $clientId : null,
            projectId: $project instanceof Project ? $project->id : null,
            queueId: $this->optionalId(TicketQueue::FOREIGN_KEY),
            assigneeId: $this->optionalId(Ticket::ASSIGNEE_ID),
            requesterEmail: RequestInput::text($this, Ticket::REQUESTER_EMAIL),
        );
    }
}
