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

namespace Simplysmart\Board\Tests\Integration\Clients;

use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Tests\Integration\BoardTestCase;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\ContractorContact;

/**
 * Klienci (C9): lista kontrahentów organizacji z kontaktem głównym i liczbą projektów, wyszukiwanie, nowy klient
 * z osobą kontaktową i uprawnienia tras.
 */
class ClientsTest extends BoardTestCase
{
    public function test_a_manager_adds_a_client_with_a_primary_contact(): void
    {
        $this->signInWithRole('manager');

        $this->post(route('board.clients.store'), ['name' => 'Sklep Kowalski', 'nip' => '526-104-08-28', 'contact_name' => 'Jan Kowalski', 'contact_email' => 'jan@example.com'])
            ->assertRedirect(route('board.clients.index'));

        $client = Contractor::query()->sole();
        $this->assertSame($this->organization->id, $client->organization_id);
        $this->assertSame('5261040828', $client->nip);
        $this->assertTrue(ContractorContact::query()->sole()->is_primary);
    }

    public function test_an_invalid_tax_id_is_an_error_at_the_field(): void
    {
        $this->signInWithRole('manager');

        $this->post(route('board.clients.store'), ['name' => 'Firma', 'nip' => '1234567890'])->assertSessionHasErrors('nip');
        $this->assertSame(0, Contractor::query()->count());
    }

    public function test_the_list_shows_contacts_and_project_counts_and_searches_by_name(): void
    {
        $this->signInWithRole('manager');
        $this->post(route('board.clients.store'), ['name' => 'Sklep Kowalski', 'contact_name' => 'Jan Kowalski']);
        $this->post(route('board.clients.store'), ['name' => 'Hotel Morski']);
        $client = Contractor::query()->where('name', 'Sklep Kowalski')->sole();
        $this->post(route('board.projects.store'), ['name' => 'Sklep B2B', 'code' => 'WEB-1', 'client' => $client->token]);

        $this->get(route('board.clients.index'))->assertOk()->assertSee('Sklep Kowalski')->assertSee('Jan Kowalski')->assertSee('Hotel Morski');
        $this->get(route('board.clients.index', ['q' => 'morski']))->assertOk()->assertSee('Hotel Morski')->assertDontSee('bd-table__primary">Sklep Kowalski', false);
        $this->assertSame(1, Project::query()->where('contractor_id', $client->id)->count());
    }

    public function test_support_sees_clients_but_cannot_add_them(): void
    {
        $this->signInWithRole('support');

        $this->get(route('board.clients.index'))->assertOk();
        $this->get(route('board.clients.create'))->assertForbidden();
        $this->post(route('board.clients.store'), ['name' => 'X'])->assertForbidden();
    }
}
