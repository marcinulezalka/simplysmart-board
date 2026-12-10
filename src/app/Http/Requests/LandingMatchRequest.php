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
use Simplysmart\Board\Landing\MatchForm;
use Simplysmart\Board\Landing\RbhPricing;

/**
 * Formularz dopasowania z landingu (Landing\MatchForm): dane firmy i kontakt, liczba użytkowników z suwaka, odpowiedzi
 * z przycisków opcji, budżet startowy
 * (`below` albo kwota pakietu z Landing\RbhPricing), opis zabezpieczania danych, zgoda na kontakt i pułapka na boty.
 */
final class LandingMatchRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [];

        foreach (MatchForm::TEXT_FIELDS as $field => $required) {
            $rules[$field] = [$required ? 'required' : 'nullable', 'string', 'max:' . MatchForm::TEXT_MAX];
        }

        $rules[MatchForm::EMAIL][] = 'email:rfc';

        foreach (MatchForm::CHOICES as $field => $options) {
            $rules[$field] = ['required', Rule::in(array_keys($options))];
        }

        $budgets = array_map(strval(...), $this->container->make(RbhPricing::class)->packages());

        return [
            ...$rules,
            MatchForm::USERS => ['required', 'integer', 'between:' . MatchForm::USERS_MIN . ',' . MatchForm::USERS_MAX],
            MatchForm::BUDGET => ['required', Rule::in([MatchForm::BUDGET_BELOW, ...$budgets])],
            MatchForm::DATA_PROTECTION => ['nullable', 'string', 'max:' . MatchForm::LONG_TEXT_MAX],
            MatchForm::CONSENT => ['accepted'],
            MatchForm::TRAP => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $attributes = [];

        foreach ([...array_keys(MatchForm::TEXT_FIELDS), MatchForm::USERS, ...array_keys(MatchForm::CHOICES), MatchForm::BUDGET, MatchForm::DATA_PROTECTION, MatchForm::CONSENT] as $field) {
            $attributes[$field] = text('board::landing.match.fields.' . $field);
        }

        return $attributes;
    }

    /** Wypełniona pułapka — zgłoszenie bota. */
    public function isTrapped(): bool
    {
        return $this->filled(MatchForm::TRAP);
    }
}
