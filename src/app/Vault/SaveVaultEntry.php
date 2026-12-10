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

namespace Simplysmart\Board\Vault;

use Illuminate\Database\ConnectionInterface;
use Simplysmart\Board\Enums\VaultAction;
use Simplysmart\Board\Models\BoardAccount;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\VaultEntry;
use Simplysmart\Board\Models\VaultGrant;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Models\Organization;

/**
 * Zakłada albo zmienia wpis sejfu w transakcji: sekret szyfrowany kluczem sejfu (puste pole przy zmianie zostawia
 * zapisany), dostępy osób zastępowane listą z formularza, zmiana wpisu w dzienniku dostępu.
 */
final readonly class SaveVaultEntry
{
    public function __construct(
        private ConnectionInterface $db,
        private VaultCipher $cipher,
        private VaultLog $log,
    ) {}

    /**
     * @throws VaultKeyMissing
     */
    public function save(Organization $organization, BoardAccount $author, VaultEntryData $data, ?VaultEntry $entry = null): VaultEntry
    {
        $secret = $data->secret === null ? null : $this->cipher->encrypt($data->secret);

        return $this->db->transaction(function () use ($organization, $author, $data, $entry, $secret): VaultEntry {
            $entry ??= new VaultEntry();
            $entry->forceFill([
                Organization::FOREIGN_KEY => $organization->id,
                Project::FOREIGN_KEY => $data->projectId,
                ColumnNames::NAME => trim($data->name),
                VaultEntry::KIND => $data->kind,
                VaultEntry::LOGIN => $data->login,
                VaultEntry::URL => $data->url,
                VaultEntry::NOTES => $data->notes,
            ]);

            if ($secret !== null) {
                $entry->forceFill([VaultEntry::SECRET => $secret]);
            }

            $entry->save();
            $entry->grants()->delete();

            foreach ($data->grants as $accountId => $level) {
                $grant = new VaultGrant();
                $grant->forceFill([VaultEntry::FOREIGN_KEY => $entry->id, VaultGrant::ACCOUNT_ID => $accountId, VaultGrant::LEVEL => $level])->save();
            }

            $this->log->record($entry, VaultAction::Updated, $author);

            return $entry;
        });
    }
}
