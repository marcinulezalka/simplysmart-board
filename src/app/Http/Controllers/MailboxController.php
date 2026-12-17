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

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Simplysmart\Polygon\Contracts\ImapClient;
use Simplysmart\Polygon\Enums\MailEncryption;
use Simplysmart\Polygon\Mail\Imap\ImapUnavailable;
use Simplysmart\Board\Http\Requests\MailboxRequest;
use Simplysmart\Board\Jobs\SyncMailboxJob;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Queries\MailboxFilterList;
use Simplysmart\Board\Queries\OrganizationMailbox;
use Simplysmart\Board\Queries\QueueList;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Http\StatusMessage;
use Simplysmart\Polygon\Mail\Rules\MailboxRuleField;
use Simplysmart\Polygon\Mail\Rules\MailboxRuleMode;
use Simplysmart\Polygon\Models\Organization;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Integracja poczty (C11): skrzynka IMAP organizacji z kolejką nowych zgłoszeń, ostatnią synchronizacją i stanem,
 * „Testuj połączenie” (od razu) i „Synchronizuj teraz” (na kolejce).
 */
final readonly class MailboxController
{
    public function __construct(
        private BoardContext $context,
        private OrganizationMailbox $mailboxes,
        private MailboxFilterList $filters,
    ) {}

    public function edit(QueueList $queues): View
    {
        $mailbox = $this->mailbox() ?? new Mailbox();

        return view('board::settings.mail', [
            'mailbox' => $mailbox,
            'queues' => $queues->in($this->context->organization()),
            'encryptions' => MailEncryption::options(allowNone: false),
            'filters' => $mailbox->exists ? $this->filters->of($mailbox) : collect(),
            'filterFields' => collect(MailboxRuleField::cases())->mapWithKeys(static fn(MailboxRuleField $field): array => [$field->value => text('board::enums.mailbox_filter_field.' . $field->value)])->all(),
            'filterModes' => collect(MailboxRuleMode::cases())->mapWithKeys(static fn(MailboxRuleMode $mode): array => [$mode->value => text('board::enums.mailbox_filter_mode.' . $mode->value)])->all(),
        ]);
    }

    public function update(MailboxRequest $request): RedirectResponse
    {
        $mailbox = $this->mailbox() ?? new Mailbox();
        $mailbox->forceFill([Organization::FOREIGN_KEY => $this->context->organization()->id, ...$request->toMailboxAttributes()])->save();

        return redirect()->route($this->context->route('settings.mail.edit'))->with(StatusMessage::KEY, text('board::mail.saved'));
    }

    public function test(ImapClient $client): RedirectResponse
    {
        $mailbox = $this->mailbox() ?? throw new NotFoundHttpException();

        try {
            $client->check($mailbox->imapSettings());
        } catch (ImapUnavailable $exception) {
            $mailbox->forceFill([Mailbox::LAST_ERROR => Str::limit($exception->getMessage(), Mailbox::ERROR_LENGTH, '')])->save();

            return redirect()->route($this->context->route('settings.mail.edit'))->withErrors(['connection' => text('board::mail.test_failed', ['error' => $exception->getMessage()])]);
        }

        $mailbox->forceFill([Mailbox::LAST_ERROR => null])->save();

        return redirect()->route($this->context->route('settings.mail.edit'))->with(StatusMessage::KEY, text('board::mail.test_ok'));
    }

    public function sync(): RedirectResponse
    {
        $mailbox = $this->mailbox() ?? throw new NotFoundHttpException();
        SyncMailboxJob::dispatch($mailbox->id);

        return redirect()->route($this->context->route('settings.mail.edit'))->with(StatusMessage::KEY, text('board::mail.sync_queued'));
    }

    private function mailbox(): ?Mailbox
    {
        return $this->mailboxes->of($this->context->organization());
    }
}
