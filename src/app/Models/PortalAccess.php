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

namespace Simplysmart\Board\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Simplysmart\Board\Models\Relations\BelongsToClient;
use Simplysmart\Polygon\Models\Contractor;
use Simplysmart\Polygon\Models\Organization;
use Simplysmart\Polygon\Models\Relations\BelongsToOrganization;

/**
 * Dostęp konta portalu do klienta (`board_portal_access`, jedno konto — jeden kontrahent organizacji): osoba klienta
 * widzi tylko zgłoszenia i projekty tego kontrahenta.
 *
 * @property int $id
 * @property int $organization_id
 * @property int $contractor_id
 * @property int $account_id
 * @property-read ClientAccount|null $account
 * @property-read Contractor|null $client
 * @property-read Organization|null $organization
 */
final class PortalAccess extends Model
{
    use BelongsToClient;
    use BelongsToOrganization;

    public const string TABLE = 'board_portal_access';

    public const string ACCOUNT_ID = 'account_id';

    protected $table = self::TABLE;

    /**
     * @return BelongsTo<ClientAccount, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(ClientAccount::class, self::ACCOUNT_ID);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [Organization::FOREIGN_KEY => 'integer', Contractor::FOREIGN_KEY => 'integer', self::ACCOUNT_ID => 'integer'];
    }
}
