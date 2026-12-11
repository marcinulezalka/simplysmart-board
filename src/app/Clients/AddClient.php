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

namespace Simplysmart\Board\Clients;

use Illuminate\Database\ConnectionInterface;
use Simplysmart\Polygon\Contractors\ContractorData;
use Simplysmart\Polygon\Contractors\SaveContact;
use Simplysmart\Polygon\Contractors\SaveContractor;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;

/**
 * Zakłada klienta organizacji (kontrahenta polygonu) w jednej transakcji, z opcjonalną osobą kontaktową jako kontaktem
 * głównym — bez imienia i nazwiska osoby kontaktu nie ma.
 */
final readonly class AddClient
{
    public function __construct(
        private ConnectionInterface $db,
        private SaveContractor $contractors,
        private SaveContact $contacts,
    ) {}

    public function add(Organization $organization, ContractorData $data, ?string $contactName, ?string $contactPhone, ?string $contactEmail): Contractor
    {
        return $this->db->transaction(function () use ($organization, $data, $contactName, $contactPhone, $contactEmail): Contractor {
            $client = $this->contractors->save($organization, $data);

            if ($contactName !== null) {
                $this->contacts->save($client, $contactName, null, $contactPhone, $contactEmail, true);
            }

            return $client;
        });
    }
}
