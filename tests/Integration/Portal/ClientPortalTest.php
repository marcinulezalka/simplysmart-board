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

namespace Simplysmart\Board\Tests\Integration\Portal;

use Illuminate\Support\Facades\Mail;
use Simplysmart\Board\Enums\TicketStatus;
use Simplysmart\Board\Models\ClientAccount;
use Simplysmart\Board\Models\PortalAccess;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Providers\ClientPortalServiceProvider;
use Simplysmart\Board\Tests\Integration\BoardTestCase;
use Simplysmart\Polygon\Contractors\ContractorData;
use Simplysmart\Polygon\Contractors\SaveContractor;
use Simplysmart\Polygon\Mail\LoginCodeMail;
use Simplysmart\Polygon\Models\Contractor;

/**
 * Portal klienta (etap 8): zespół nadaje dostęp osobie klienta, osoba loguje się w strefie `board_client` kodem
 * i PIN-em, widzi i zakłada tylko zgłoszenia swojego klienta (bez notatek wewnętrznych), a odpowiedź wznawia
 * zgłoszenie; odebranie dostępu usuwa konto.
 */
class ClientPortalTest extends BoardTestCase
{
    private const string CLIENT_EMAIL = 'jan@klient.example';

    public function test_a_client_contact_sees_only_their_tickets_without_internal_notes(): void
    {
        $client = $this->grantAccess('Sklep Kowalski');
        $other = app(SaveContractor::class)->save($this->organization, new ContractorData('Inny klient'));
        $this->post(route('board.tickets.store'), ['name' => 'Cudze zgłoszenie', 'body' => 'Nie dla klienta.', 'priority' => 'normal', 'client' => $other->token])->assertSessionHasNoErrors();
        $this->post(route('board.tickets.store'), ['name' => 'Błąd koszyka', 'body' => 'Koszyk się nie zapisuje.', 'priority' => 'normal', 'client' => $client->token])->assertSessionHasNoErrors();
        $own = Ticket::query()->where('name', 'Błąd koszyka')->sole();
        $foreign = Ticket::query()->where('name', 'Cudze zgłoszenie')->sole();
        $this->post(route('board.tickets.messages.store', $own->token), ['body' => 'Notatka zespołu o koszyku', 'direction' => 'note'])->assertSessionHasNoErrors();
        $this->post(route('board.auth.logout'));

        $this->signInToPortal();

        $this->get(route('board_client.dashboard'))->assertOk()->assertSee('Błąd koszyka')->assertDontSee('Cudze zgłoszenie');
        $this->get(route('board_client.tickets.show', $own->token))->assertOk()->assertSee('Koszyk się nie zapisuje.')->assertDontSee('Notatka zespołu o koszyku');
        $this->get(route('board_client.tickets.show', $foreign->token))->assertNotFound();
        $this->get(route('board.dashboard'))->assertRedirect();
    }

    public function test_a_client_contact_opens_a_ticket_and_a_reply_reopens_a_resolved_one(): void
    {
        $client = $this->grantAccess('Sklep Kowalski');
        $this->post(route('board.auth.logout'));
        $this->signInToPortal();

        $this->post(route('board_client.tickets.store'), ['name' => 'Nie działa logowanie', 'body' => 'Po zalogowaniu widzę błąd.'])->assertSessionHasNoErrors();
        $ticket = Ticket::query()->sole();
        $this->assertSame($client->id, $ticket->contractor_id);
        $this->assertSame(self::CLIENT_EMAIL, $ticket->requester_email);

        $ticket->forceFill(['status' => TicketStatus::Resolved->value])->save();
        $this->post(route('board_client.tickets.reply', $ticket->token), ['body' => 'Błąd wrócił.'])->assertSessionHasNoErrors();

        $this->assertNotSame(TicketStatus::Resolved, $ticket->refresh()->status);
        $this->assertSame(2, TicketMessage::query()->where('ticket_id', $ticket->id)->count());
    }

    public function test_revoking_access_removes_the_portal_account(): void
    {
        $this->grantAccess('Sklep Kowalski');
        $access = PortalAccess::query()->sole();

        $this->delete(route('board.settings.portal.destroy', $access->id))->assertRedirect();

        $this->assertSame(0, PortalAccess::query()->count());
        $this->assertSame(0, ClientAccount::query()->count());
    }

    public function test_access_needs_the_settings_permission_and_a_client_of_the_organization(): void
    {
        $foreign = app(SaveContractor::class)->save($this->organization('Obca'), new ContractorData('Cudzy klient'));
        $this->signInWithRole('owner');
        $this->post(route('board.settings.portal.store'), ['client' => $foreign->token, 'name' => 'Jan', 'email' => self::CLIENT_EMAIL])->assertSessionHasErrors('client');
        $this->post(route('board.auth.logout'));

        $this->signInWithRole('support', 'support@example.com', 'Sara Support');
        $this->get(route('board.settings.portal.index'))->assertForbidden();
    }

    private function grantAccess(string $clientName): Contractor
    {
        $client = app(SaveContractor::class)->save($this->organization, new ContractorData($clientName));
        $this->signInWithRole('owner');
        $this->post(route('board.settings.portal.store'), ['client' => $client->token, 'name' => 'Jan Klient', 'email' => self::CLIENT_EMAIL])->assertSessionHasNoErrors();
        $this->get(route('board.settings.portal.index'))->assertOk()->assertSee(self::CLIENT_EMAIL);

        return $client;
    }

    private function signInToPortal(): void
    {
        $zone = ClientPortalServiceProvider::ZONE;
        Mail::fake();
        $this->post(route($zone . '.auth.login.store'), ['email' => self::CLIENT_EMAIL]);
        $code = '';
        Mail::assertSent(LoginCodeMail::class, static function (LoginCodeMail $mail) use (&$code): bool {
            $code = $mail->code;

            return true;
        });
        $this->post(route($zone . '.auth.code.store'), ['code' => $code]);
        $this->post(route($zone . '.auth.pin-setup.store'), ['pin' => self::PIN, 'pin_confirmation' => self::PIN])->assertRedirect();
    }
}
