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

namespace Simplysmart\Board\Tests\Integration\Tickets;

use Illuminate\Support\Facades\Mail;
use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Enums\QueueSource;
use Simplysmart\Board\Enums\SlaClock;
use Simplysmart\Board\Enums\TicketStatus;
use Simplysmart\Board\Mail\TicketReplyMail;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Tests\Integration\BoardTestCase;
use Simplysmart\Board\Tickets\QueueData;
use Simplysmart\Board\Tickets\SaveQueue;
use Simplysmart\Polygon\Contractors\ContractorData;
use Simplysmart\Polygon\Contractors\SaveContractor;

/**
 * Zgłoszenia (C4, C5): numeracja w organizacji, termin SLA z kolejki, klient i kolejka z projektu, wątek (odpowiedź
 * mailem z `Message-ID`, notatka wewnętrzna), przypisanie, rozwiązanie, filtr listy, uprawnienia i izolacja
 * organizacji.
 */
class TicketsTest extends BoardTestCase
{
    public function test_tickets_are_numbered_per_organization_with_an_sla_due_date_from_the_queue(): void
    {
        $this->signInWithRole('support');
        $queue = $this->queue('Wsparcie', 4 * 60, SlaClock::Calendar);
        $this->travelTo('2026-12-10 10:00:00');

        $this->post(route('board.tickets.store'), ['name' => 'Nie działa formularz', 'body' => 'Formularz kontaktowy zwraca błąd 500.', 'priority' => 'high', 'queue_id' => $queue->id, 'requester_email' => 'jan@example.com'])
            ->assertSessionHasNoErrors()
            ->assertRedirect();
        $this->post(route('board.tickets.store'), ['name' => 'Drugie', 'body' => 'Treść', 'priority' => 'normal']);

        [$first, $second] = Ticket::query()->orderBy('id')->get()->all();
        $this->assertSame([1, 2], [$first->number, $second->number]);
        $this->assertSame('ZG-1', $first->reference());
        $this->assertSame('2026-12-10 14:00', $first->sla_due_at?->format('Y-m-d H:i'));
        $this->assertNull($second->sla_due_at);
        $this->assertSame(TicketStatus::New, $first->status);
        $message = TicketMessage::query()->where(Ticket::FOREIGN_KEY, $first->id)->sole();
        $this->assertSame(MessageDirection::Incoming, $message->direction);
        $this->assertSame('jan@example.com', $message->sender_email);

        $this->get(route('board.tickets.show', $first->token))->assertOk()->assertSee('ZG-1')->assertSee('Formularz kontaktowy zwraca błąd 500.');
    }

    public function test_a_ticket_of_a_project_takes_its_client_and_queue(): void
    {
        $manager = $this->signInWithRole('manager');
        $client = app(SaveContractor::class)->save($this->organization, new ContractorData('Sklep Kowalski'));
        $queue = $this->queue('Sklep', 8 * 60, SlaClock::Business);
        $this->post(route('board.projects.store'), ['name' => 'Sklep B2B', 'code' => 'WEB-1', 'client' => $client->token, 'queue_id' => $queue->id])->assertSessionHasNoErrors();
        $project = Project::query()->sole();

        $this->post(route('board.tickets.store'), ['name' => 'Koszyk', 'body' => 'Koszyk się nie zapisuje.', 'priority' => 'normal', 'project' => $project->token, 'assignee_id' => $manager->id])->assertSessionHasNoErrors();

        $ticket = Ticket::query()->sole();
        $this->assertSame($client->id, $ticket->contractor_id);
        $this->assertSame($queue->id, $ticket->queue_id);
        $this->assertNotNull($ticket->sla_due_at);
        $this->assertSame(TicketStatus::Open, $ticket->status);
        $this->get(route('board.projects.show', $project->token))->assertOk()->assertSee('ZG-1');
    }

    public function test_a_reply_is_mailed_to_the_requester_and_the_ticket_waits_for_the_client(): void
    {
        Mail::fake();
        $this->signInWithRole('support');
        $ticket = $this->ticket('jan@example.com');

        $this->post(route('board.tickets.messages.store', $ticket->token), ['body' => 'Poprawiliśmy formularz.', 'direction' => 'outgoing'])->assertRedirect();

        $reply = TicketMessage::query()->where(TicketMessage::DIRECTION, MessageDirection::Outgoing->value)->sole();
        $this->assertNotNull($reply->message_id);
        $this->assertNotNull($reply->sent_at);
        Mail::assertSent(TicketReplyMail::class, static fn(TicketReplyMail $mail): bool => $mail->hasTo('jan@example.com') && $mail->envelope()->subject === '[ZG-1] Nie działa formularz' && $mail->headers()->messageId === $reply->message_id);
        $ticket->refresh();
        $this->assertSame(TicketStatus::Waiting, $ticket->status);
        $this->assertNotNull($ticket->first_response_at);
    }

    public function test_a_note_stays_inside_the_team_and_a_reply_without_an_address_is_only_saved(): void
    {
        Mail::fake();
        $this->signInWithRole('support');
        $ticket = $this->ticket(null);

        $this->post(route('board.tickets.messages.store', $ticket->token), ['body' => 'Sprawdzić logi SMTP.', 'direction' => 'note'])->assertRedirect();
        $this->post(route('board.tickets.messages.store', $ticket->token), ['body' => 'Odpowiedź bez adresu.', 'direction' => 'outgoing'])->assertSessionHas('status');

        Mail::assertNotSent(TicketReplyMail::class);
        $this->assertSame(1, TicketMessage::query()->where(TicketMessage::DIRECTION, MessageDirection::Note->value)->count());
        $this->assertNull(TicketMessage::query()->where(TicketMessage::DIRECTION, MessageDirection::Outgoing->value)->sole()->sent_at);
        $this->get(route('board.tickets.show', $ticket->token))->assertSee('Sprawdzić logi SMTP.')->assertSee(text('board::tickets.thread.not_sent_badge'));
    }

    public function test_assign_resolve_and_reopen(): void
    {
        $support = $this->signInWithRole('support');
        $ticket = $this->ticket(null);

        $this->patch(route('board.tickets.assign', $ticket->token), ['assignee_id' => $support->id])->assertRedirect();
        $this->assertSame([TicketStatus::Open, $support->id], [$ticket->refresh()->status, $ticket->assignee_id]);

        $this->patch(route('board.tickets.resolve', $ticket->token))->assertRedirect();
        $this->assertSame(TicketStatus::Resolved, $ticket->refresh()->status);
        $this->assertNotNull($ticket->resolved_at);
        $this->get(route('board.tickets.index'))->assertDontSee('Nie działa formularz');
        $this->get(route('board.tickets.index', ['status' => 'resolved']))->assertSee('Nie działa formularz');

        $this->patch(route('board.tickets.reopen', $ticket->token))->assertRedirect();
        $this->assertSame(TicketStatus::Open, $ticket->refresh()->status);
        $this->assertNull($ticket->resolved_at);
    }

    public function test_an_assignee_from_another_organization_is_rejected(): void
    {
        $this->signInWithRole('support');
        $ticket = $this->ticket(null);
        $stranger = $this->zoneStaff('obcy@example.com', 'Obcy Ktoś', [$this->organization('Obca')->id => ['support']]);

        $this->patch(route('board.tickets.assign', $ticket->token), ['assignee_id' => $stranger->getKey()])->assertSessionHasErrors('assignee_id');
        $this->assertNull($ticket->refresh()->assignee_id);
    }

    public function test_without_ticket_permissions_the_screens_are_refused_and_foreign_tickets_are_not_found(): void
    {
        $this->signInWithRole('guest');
        $this->get(route('board.tickets.index'))->assertForbidden();
        $this->post(route('board.auth.logout'));

        $this->signInWithRole('support', 'support@example.com', 'Sara Support');
        $foreign = new Ticket();
        $foreign->forceFill(['organization_id' => $this->organization('Obca')->id, 'number' => 1, 'name' => 'Cudze'])->save();

        $this->get(route('board.tickets.show', $foreign->token))->assertNotFound();
    }

    public function test_the_dashboard_lists_the_sla_queue_by_due_date(): void
    {
        $this->signInWithRole('support');
        $this->ticket(null, 'Pilne zgłoszenie', $this->queue('Szybka', 2 * 60, SlaClock::Calendar));
        $this->ticket(null, 'Spokojne zgłoszenie', $this->queue('Wolna', 48 * 60, SlaClock::Calendar));

        $this->get(route('board.dashboard'))->assertOk()->assertSeeInOrder(['Pilne zgłoszenie', 'Spokojne zgłoszenie'])->assertSee(text('board::tickets.dashboard.sla_queue'));
    }

    private function queue(string $name, ?int $resolveMinutes, SlaClock $clock): TicketQueue
    {
        return app(SaveQueue::class)->save($this->organization, new QueueData($name, QueueSource::Manual, $clock, null, $resolveMinutes));
    }

    private function ticket(?string $requester, string $subject = 'Nie działa formularz', ?TicketQueue $queue = null): Ticket
    {
        $this->post(route('board.tickets.store'), ['name' => $subject, 'body' => 'Formularz zwraca błąd.', 'priority' => 'normal', 'requester_email' => $requester, 'queue_id' => $queue?->id])->assertSessionHasNoErrors();

        return Ticket::query()->where('name', $subject)->sole();
    }
}
