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
use Simplysmart\Board\Enums\QueueSource;
use Simplysmart\Board\Enums\SlaClock;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Tickets\QueueData;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Http\RequestInput;

/**
 * Kolejka zgłoszeń (C12 „Kolejki zgłoszeń”): nazwa, źródło, zegar SLA i czasy SLA w godzinach (zapis w minutach;
 * puste — bez terminu).
 */
final class QueueRequest extends FormRequest
{
    public const string RESPONSE_HOURS = 'sla_response_hours';

    public const string RESOLVE_HOURS = 'sla_resolve_hours';

    private const int MINUTES_PER_HOUR = 60;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $hours = ['nullable', 'integer', 'min:1', 'max:' . TicketQueue::SLA_MAX_HOURS];

        return [
            ColumnNames::NAME => ['required', 'string', 'max:255'],
            TicketQueue::SOURCE => ['required', Rule::enum(QueueSource::class)],
            TicketQueue::SLA_CLOCK => ['required', Rule::enum(SlaClock::class)],
            self::RESPONSE_HOURS => $hours,
            self::RESOLVE_HOURS => $hours,
            ColumnNames::IS_ACTIVE => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ColumnNames::NAME => text_data('board::' . TicketQueue::class, ColumnNames::NAME),
            self::RESPONSE_HOURS => text_data('board::' . TicketQueue::class, TicketQueue::SLA_RESPONSE_MINUTES),
            self::RESOLVE_HOURS => text_data('board::' . TicketQueue::class, TicketQueue::SLA_RESOLVE_MINUTES),
        ];
    }

    public function toQueueData(): QueueData
    {
        return new QueueData(
            name: RequestInput::required($this, ColumnNames::NAME),
            source: QueueSource::tryFrom($this->string(TicketQueue::SOURCE)->value()) ?? QueueSource::Manual,
            clock: SlaClock::tryFrom($this->string(TicketQueue::SLA_CLOCK)->value()) ?? SlaClock::Business,
            responseMinutes: $this->minutes(self::RESPONSE_HOURS),
            resolveMinutes: $this->minutes(self::RESOLVE_HOURS),
            active: $this->boolean(ColumnNames::IS_ACTIVE),
        );
    }

    private function minutes(string $field): ?int
    {
        return $this->filled($field) ? $this->integer($field) * self::MINUTES_PER_HOUR : null;
    }
}
