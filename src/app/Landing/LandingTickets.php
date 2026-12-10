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

use Illuminate\Config\Repository;
use Simplysmart\Board\Enums\QueueSource;
use Simplysmart\Board\Enums\TicketPriority;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Tickets\OpenTicket;
use Simplysmart\Board\Tickets\TicketData;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Install\OrganizationInstaller;
use Simplysmart\Polygon\Models\Organization;

/**
 * Zgłoszenie z formularza dopasowania landingu zapisane w bazie jako zgłoszenie board (Tickets\OpenTicket), bez
 * maila do zespołu: temat z firmą i werdyktem, treść tekstowa z wynikiem oceny
 * i odpowiedziami (`body()`, etykiety z lang `board::landing.match.*`), adres zgłaszającego jako odbiorca odpowiedzi z wątku zgłoszenia. Organizacja
 * z `board.landing.organization` (klucz z pliku instalacji, `BOARD_LANDING_ORGANIZATION`; pusty — jedyna
 * organizacja poza hero), kolejka — pierwsza aktywna kolejka organizacji ze źródłem „Landing” (brak — bez kolejki).
 * Brak dopasowania dostaje niski priorytet.
 */
final readonly class LandingTickets
{
    public function __construct(
        private OpenTicket $open,
        private Repository $config,
    ) {}

    /**
     * @param array<string, mixed> $answers Odpowiedzi z formularza (Landing\MatchForm).
     *
     * @throws LandingNotConfigured Gdy nie da się ustalić organizacji landingu.
     */
    public function open(array $answers, MatchResult $result): Ticket
    {
        $organization = $this->organization() ?? throw new LandingNotConfigured('Set BOARD_LANDING_ORGANIZATION to the install key of the landing organization.');
        $answer = static fn(string $field): string => is_scalar($answers[$field] ?? null) ? (string) $answers[$field] : '';
        $query = TicketQueue::query();
        $query->where(Organization::FOREIGN_KEY, $organization->id)->where(TicketQueue::SOURCE, QueueSource::Landing->value)->where(ColumnNames::IS_ACTIVE, true)->orderBy('id');
        $queue = $query->first();

        return $this->open->open($organization, new TicketData(
            subject: text('board::landing.match.ticket_subject', [
                'company' => $answer(MatchForm::COMPANY),
                'verdict' => text('board::landing.match.results.' . $result->verdict . '.badge'),
            ]),
            body: $this->body($answer, $result),
            priority: $result->verdict === MatchResult::NO_FIT ? TicketPriority::Low : TicketPriority::Normal,
            queueId: $queue?->id,
            requesterEmail: $answer(MatchForm::EMAIL),
        ));
    }

    /**
     * Treść zgłoszenia: werdykt, pakiet i priorytety, potem odpowiedzi z etykietami pól i opcji.
     *
     * @param \Closure(string): string $answer
     */
    private function body(\Closure $answer, MatchResult $result): string
    {
        $label = static fn(string $field): string => text('board::landing.match.fields.' . $field);
        $lines = [text('board::landing.match.ticket_intro'), '', text('board::landing.match.results.' . $result->verdict . '.badge')];

        if ($result->budget !== null) {
            $lines[] = text('board::landing.match.ticket_package', ['budget' => local_money($result->budget), 'hours' => $result->hours, 'rate' => local_money((float) $result->rate)]);
        }

        if ($result->priorities !== []) {
            $lines[] = text('board::landing.match.priorities.label') . ': ' . implode(', ', array_map(static fn(string $priority): string => text('board::landing.match.priorities.' . $priority), $result->priorities));
        }

        $lines[] = '';

        foreach (array_keys(MatchForm::TEXT_FIELDS) as $field) {
            $lines[] = $label($field) . ': ' . $answer($field);
        }

        $users = (int) $answer(MatchForm::USERS);
        $lines[] = $label(MatchForm::USERS) . ': ' . ($users >= MatchForm::USERS_MAX ? text('board::landing.match.users_max') : text('board::landing.match.users_value', ['count' => $users]));

        foreach (array_keys(MatchForm::CHOICES) as $field) {
            $lines[] = $label($field) . ': ' . text('board::landing.match.options.' . $field . '.' . $answer($field));
        }

        $budget = $answer(MatchForm::BUDGET);
        $lines[] = $label(MatchForm::BUDGET) . ': ' . ($budget === MatchForm::BUDGET_BELOW ? text('board::landing.match.budget_below_ticket') : local_money((int) $budget));
        $lines[] = $label(MatchForm::DATA_PROTECTION) . ': ' . $answer(MatchForm::DATA_PROTECTION);

        return implode("\n", $lines);
    }

    private function organization(): ?Organization
    {
        $key = $this->config->get('board.landing.organization');

        if (is_string($key) && trim($key) !== '') {
            $query = Organization::query();
            $query->where(ColumnNames::JSON_ATTRIBUTES . '->' . OrganizationInstaller::INSTALL_KEY, trim($key));

            return $query->first();
        }

        $query = Organization::query();
        $query->whereKeyNot(Organization::HERO_ID)->limit(2);
        $candidates = $query->get();

        return $candidates->count() === 1 ? $candidates->first() : null;
    }
}
