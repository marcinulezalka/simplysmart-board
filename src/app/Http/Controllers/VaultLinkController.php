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

namespace Simplysmart\Board\Http\Controllers;

use Illuminate\Http\Response;
use Simplysmart\Board\Vault\VaultLinks;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Otwarcie linku czasowego sejfu bez logowania (trasa publiczna strefy): sekret przy pierwszym otwarciu w terminie,
 * potem strona „link wygasł”; nieznany token — 404. Odpowiedź bez zapisu w pamięci podręcznej i bez indeksowania.
 */
final readonly class VaultLinkController
{
    public function __invoke(string $token, VaultLinks $links): Response
    {
        $opened = $links->open($token);

        if ($opened === false) {
            throw new NotFoundHttpException();
        }

        [$entry, $secret] = $opened;

        return response()->view('board::vault.link', ['entry' => $entry, 'secret' => $secret], $secret === null ? 410 : 200)
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex');
    }
}
