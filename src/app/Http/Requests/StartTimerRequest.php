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
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\TimeTask;
use Simplysmart\Polygon\Http\RequestInput;

/**
 * Start licznika (monitoring na pulpicie, panel czasu): tytuł zadania i projekt organizacji (token). Bez tytułu —
 * „Podaj tytuł zadania”.
 */
final class StartTimerRequest extends FormRequest
{
    use ResolvesTeamRecords;

    public const string TITLE = 'title';

    public const string PROJECT = 'project';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            self::TITLE => ['required', 'string', 'max:' . TimeTask::TITLE_MAX_LENGTH],
            self::PROJECT => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [self::TITLE . '.required' => text('board::time.errors.title'), self::PROJECT . '.required' => text('board::time.errors.project')];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled(self::PROJECT) && ! $this->projectFrom(self::PROJECT) instanceof Project) {
                    $validator->errors()->add(self::PROJECT, text('board::tickets.project_unknown'));
                }
            },
        ];
    }

    public function title(): string
    {
        return RequestInput::required($this, self::TITLE);
    }

    public function project(): Project
    {
        $project = $this->projectFrom(self::PROJECT);

        return $project instanceof Project ? $project : throw new \LogicException('Projekt sprawdza walidacja.');
    }
}
