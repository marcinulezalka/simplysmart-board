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

use Illuminate\Http\RedirectResponse;
use Simplysmart\Board\Http\Requests\MailboxFilterRequest;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\MailboxFilter;
use Simplysmart\Board\Queries\MailboxFilterList;
use Simplysmart\Board\Queries\OrganizationMailbox;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Http\StatusMessage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Ustawienia → Integracja poczty: reguły filtra skrzynki (C11) — dodanie i usunięcie. Skrzynka bez żadnej reguły
 * `Include` zakłada zgłoszenie z każdego nowego wątku (zachowanie sprzed filtrów); reguła `Exclude`, która pasuje,
 * zawsze go blokuje.
 */
final readonly class MailboxFilterController
{
    public function __construct(
        private BoardContext $context,
        private OrganizationMailbox $mailboxes,
        private MailboxFilterList $filters,
    ) {}

    public function store(MailboxFilterRequest $request): RedirectResponse
    {
        $mailbox = $this->mailboxes->of($this->context->organization()) ?? throw new NotFoundHttpException();

        $field = $request->field();
        $mode = $request->mode();

        $filter = new MailboxFilter();
        $filter->forceFill([
            Mailbox::FOREIGN_KEY => $mailbox->id,
            MailboxFilter::FIELD => $field,
            MailboxFilter::MODE => $mode,
            MailboxFilter::VALUE => $request->value(),
            ColumnNames::NAME => text('board::enums.mailbox_filter_mode.' . $mode->value) . ' — ' . text('board::enums.mailbox_filter_field.' . $field->value) . ': ' . $request->value(),
        ])->save();

        return redirect()->route($this->context->route('settings.mail.edit'))->with(StatusMessage::KEY, text('board::mail.filter_added'));
    }

    public function destroy(int $filter): RedirectResponse
    {
        $mailbox = $this->mailboxes->of($this->context->organization()) ?? throw new NotFoundHttpException();
        $model = $this->filters->find($mailbox, $filter) ?? throw new NotFoundHttpException();
        $model->delete();

        return redirect()->route($this->context->route('settings.mail.edit'))->with(StatusMessage::KEY, text('board::mail.filter_removed'));
    }
}
