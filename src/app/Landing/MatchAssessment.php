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

namespace Simplysmart\Board\Landing;

/**
 * Ocena zgłoszenia z formularza dopasowania: „najtaniej i bez planowania” — brak dopasowania, budżet poniżej
 * najmniejszego pakietu — rekomendacja startu od niego, w pozostałych przypadkach dopasowanie z pakietem i liczbą RBH
 * z cennika (Landing\RbhPricing). Priorytety: dług technologiczny, bezpieczeństwo, szkolenie zespołu, stała obsługa, procesy działania.
 */
final readonly class MatchAssessment
{
    public function __construct(private RbhPricing $pricing) {}

    /**
     * @param array<string, mixed> $answers zwalidowane pola Landing\MatchForm
     */
    public function assess(array $answers): MatchResult
    {
        $priorities = $this->priorities($answers);

        if (($answers[MatchForm::APPROACH] ?? null) === MatchForm::APPROACH_CHEAP) {
            return new MatchResult(MatchResult::NO_FIT, $priorities, null, null, null);
        }

        $budget = $answers[MatchForm::BUDGET] ?? null;

        if (! is_numeric($budget)) {
            return new MatchResult(MatchResult::LOW_BUDGET, $priorities, null, null, null);
        }

        $budget = (int) $budget;

        return new MatchResult(MatchResult::FIT, $priorities, $budget, $this->pricing->rateFor($budget), $this->pricing->hoursFor($budget));
    }

    /**
     * @param array<string, mixed> $answers
     * @return list<string>
     */
    private function priorities(array $answers): array
    {
        $rules = [
            'tech_debt' => in_array($answers[MatchForm::TECH_DEBT] ?? null, ['high', 'medium'], true),
            'security' => in_array($answers[MatchForm::SECURITY] ?? null, ['low', 'basic', 'good'], true),
            'training' => ($answers[MatchForm::TRAINING] ?? null) !== 'none',
            'support' => ($answers[MatchForm::IT_DEPARTMENT] ?? null) === 'external',
            'processes' => ($answers[MatchForm::PROCESSES] ?? null) !== MatchForm::PROCESSES_APPLIED,
        ];

        return array_keys(array_filter($rules));
    }
}
