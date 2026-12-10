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

namespace Simplysmart\Board\Portal;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Models\ClientAccount;
use Simplysmart\Board\Models\PortalAccess;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Tickets\OpenTicket;
use Simplysmart\Board\Tickets\TicketData;
use Simplysmart\Board\Tickets\TicketThread;
use Simplysmart\Board\Tickets\TicketWorkflow;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;

/**
 * Zgłoszenia i projekty klienta w portalu: tylko kontrahenta z dostępu konta, wątek bez notatek wewnętrznych;
 * nowe zgłoszenie i odpowiedź zapisują się jako wiadomości zgłaszającego (z adresem konta), odpowiedź wznawia
 * zgłoszenie oczekujące albo rozwiązane.
 */
final readonly class PortalTickets
{
    public function __construct(
        private ConnectionInterface $db,
        private OpenTicket $open,
        private TicketThread $thread,
        private TicketWorkflow $workflow,
    ) {}

    /**
     * @return Collection<int, Ticket>
     */
    public function tickets(PortalAccess $access): Collection
    {
        $query = $this->ticketQuery($access);
        $query->with('project')->orderByDesc(Ticket::NUMBER);

        return $query->get();
    }

    public function ticket(PortalAccess $access, string $token): ?Ticket
    {
        $query = $this->ticketQuery($access);
        $query->where('token', $token)->with(['project', 'messages' => static fn($messages) => $messages->where(TicketMessage::DIRECTION, '!=', MessageDirection::Note->value)->orderBy('id')]);

        return $query->first();
    }

    /**
     * @return Collection<int, Project>
     */
    public function projects(PortalAccess $access): Collection
    {
        $query = Project::query();
        $query->where(Organization::FOREIGN_KEY, $access->organization_id)->where(Contractor::FOREIGN_KEY, $access->contractor_id)->orderBy('name');

        return $query->get();
    }

    public function project(PortalAccess $access, string $token): ?Project
    {
        return $this->projects($access)->firstWhere('token', $token);
    }

    public function open(PortalAccess $access, ClientAccount $account, string $subject, string $body, ?Project $project): Ticket
    {
        $organization = Organization::query()->findOrFail($access->organization_id);

        return $this->open->open($organization, new TicketData(
            subject: $subject,
            body: $body,
            clientId: $access->contractor_id,
            projectId: $project?->id,
            requesterEmail: $account->email,
        ));
    }

    public function reply(Ticket $ticket, ClientAccount $account, string $body): TicketMessage
    {
        return $this->db->transaction(function () use ($ticket, $account, $body): TicketMessage {
            $message = $this->thread->add($ticket, MessageDirection::Incoming, $body, null, $account->email);
            $this->workflow->requesterReplied($ticket);

            return $message;
        });
    }

    /**
     * @return Builder<Ticket>
     */
    private function ticketQuery(PortalAccess $access): Builder
    {
        $query = Ticket::query();
        $query->where(Organization::FOREIGN_KEY, $access->organization_id)->where(Contractor::FOREIGN_KEY, $access->contractor_id);

        return $query;
    }
}
