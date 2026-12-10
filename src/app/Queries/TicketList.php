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

namespace Simplysmart\Board\Queries;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Enums\TicketStatus;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Organization;

/**
 * Odczyt zgłoszeń organizacji: lista z filtrem stanu (domyślnie nierozwiązane), kolejka SLA (najbliższy termin
 * pierwszy), ostatnie zgłoszenia, zgłoszenia projektu, zgłoszenie po tokenie i liczby zgłoszeń klientów.
 */
final readonly class TicketList
{
    /** Relacje wiersza listy. */
    private const array ROW = ['client', 'project', 'assignee', 'queue'];

    /**
     * Zgłoszenia w stanie (null — wszystkie nierozwiązane): najbliższy termin SLA pierwszy, bez terminu na końcu,
     * potem najnowsze.
     *
     * @return Collection<int, Ticket>
     */
    public function in(Organization $organization, ?TicketStatus $status = null): Collection
    {
        $query = $this->query($organization)->with(self::ROW);
        $query->whereIn(ColumnNames::STATUS, $status === null ? array_column(TicketStatus::unresolved(), 'value') : [$status->value]);

        if ($status === TicketStatus::Resolved) {
            $query->orderByDesc(Ticket::RESOLVED_AT);
        } else {
            $query->orderByRaw(Ticket::SLA_DUE_AT . ' is null')->orderBy(Ticket::SLA_DUE_AT);
        }

        $query->orderByDesc(Ticket::NUMBER);

        return $query->get();
    }

    /**
     * Nierozwiązane zgłoszenia z terminem SLA, od najbliższego (pulpit).
     *
     * @return Collection<int, Ticket>
     */
    public function slaQueue(Organization $organization, int $limit): Collection
    {
        $query = $this->query($organization)->with(self::ROW);
        $query->whereIn(ColumnNames::STATUS, array_column(TicketStatus::unresolved(), 'value'))->whereNotNull(Ticket::SLA_DUE_AT);
        $query->orderBy(Ticket::SLA_DUE_AT)->limit($limit);

        return $query->get();
    }

    /**
     * @return Collection<int, Ticket>
     */
    public function recent(Organization $organization, int $limit): Collection
    {
        $query = $this->query($organization);
        $query->with(self::ROW)->orderByDesc(Ticket::NUMBER)->limit($limit);

        return $query->get();
    }

    /**
     * @return Collection<int, Ticket>
     */
    public function ofProject(Project $project): Collection
    {
        $query = Ticket::query();
        $query->where(Project::FOREIGN_KEY, $project->id)->with(self::ROW)->orderByDesc(Ticket::NUMBER);

        return $query->get();
    }

    public function findByToken(Organization $organization, string $token): ?Ticket
    {
        return $this->query($organization)->where(ColumnNames::TOKEN, $token)->first();
    }

    /**
     * Liczba nierozwiązanych zgłoszeń organizacji (licznik paska bocznego i pulpitu).
     */
    /**
     * Nowe zgłoszenia z poczty (pierwsza wiadomość z nagłówkiem maila) — licznik przycisku „Z poczty (n)”.
     */
    public function newFromMailCount(Organization $organization): int
    {
        $query = Ticket::query();
        $query->where(Organization::FOREIGN_KEY, $organization->id)->where(ColumnNames::STATUS, TicketStatus::New->value);
        $query->whereHas('messages', static fn($messages) => $messages->where(TicketMessage::DIRECTION, MessageDirection::Incoming->value)->whereNotNull(TicketMessage::MESSAGE_ID));

        return $query->count();
    }

    public function unresolvedCount(Organization $organization): int
    {
        return $this->query($organization)->whereIn(ColumnNames::STATUS, array_column(TicketStatus::unresolved(), 'value'))->count();
    }

    /**
     * Liczba zgłoszeń każdego klienta organizacji (id kontrahenta => liczba).
     *
     * @param list<int> $clientIds
     * @return array<int, int>
     */
    public function countsByClient(Organization $organization, array $clientIds): array
    {
        return ClientCounts::of($this->query($organization), $clientIds);
    }

    /**
     * @return Builder<Ticket>
     */
    private function query(Organization $organization): Builder
    {
        return Ticket::query()->where(Organization::FOREIGN_KEY, $organization->id);
    }
}
