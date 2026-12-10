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

namespace Simplysmart\Board\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Simplysmart\Board\Enums\MailEncryption;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Queries\QueueList;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Rules\PublicHost;

/**
 * Skrzynka IMAP organizacji: host publiczny (ochrona SSRF, Rules\PublicHost polygonu), port, szyfrowanie, login,
 * hasło (wymagane przy pierwszym zapisie; puste przy zmianie zostawia zapisane), folder, kolejka organizacji (token)
 * i stan synchronizacji.
 */
final class MailboxRequest extends FormRequest
{
    public const string QUEUE = 'queue';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $hasMailbox = $this->mailbox() instanceof Mailbox;

        return [
            Mailbox::HOST => ['required', 'string', 'max:255', app(PublicHost::class)],
            Mailbox::PORT => ['required', 'integer', 'min:1', 'max:65535'],
            Mailbox::ENCRYPTION => ['required', Rule::enum(MailEncryption::class)],
            Mailbox::USERNAME => ['required', 'string', 'max:255'],
            Mailbox::PASSWORD => [$hasMailbox ? 'nullable' : 'required', 'string', 'max:500'],
            Mailbox::FOLDER => ['required', 'string', 'max:100'],
            self::QUEUE => ['required', 'string'],
            ColumnNames::IS_ACTIVE => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $model = 'board::' . Mailbox::class;

        return [
            Mailbox::HOST => text_data($model, Mailbox::HOST),
            Mailbox::PORT => text_data($model, Mailbox::PORT),
            Mailbox::USERNAME => text_data($model, Mailbox::USERNAME),
            Mailbox::PASSWORD => text_data($model, Mailbox::PASSWORD),
            Mailbox::FOLDER => text_data($model, Mailbox::FOLDER),
            self::QUEUE => text_data($model, TicketQueue::FOREIGN_KEY),
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled(self::QUEUE) && ! $this->queue() instanceof TicketQueue) {
                    $validator->errors()->add(self::QUEUE, text('board::mail.queue_unknown'));
                }
            },
        ];
    }

    /**
     * Wartości do zapisu skrzynki (hasło tylko, gdy podane).
     *
     * @return array<string, mixed>
     */
    public function toMailboxAttributes(): array
    {
        $attributes = [
            ColumnNames::NAME => $this->string(Mailbox::USERNAME)->trim()->value(),
            Mailbox::HOST => $this->string(Mailbox::HOST)->trim()->lower()->value(),
            Mailbox::PORT => $this->integer(Mailbox::PORT),
            Mailbox::ENCRYPTION => MailEncryption::from($this->string(Mailbox::ENCRYPTION)->value()),
            Mailbox::USERNAME => $this->string(Mailbox::USERNAME)->trim()->value(),
            Mailbox::FOLDER => $this->string(Mailbox::FOLDER)->trim()->value(),
            TicketQueue::FOREIGN_KEY => $this->queue()?->id,
            ColumnNames::IS_ACTIVE => $this->boolean(ColumnNames::IS_ACTIVE),
        ];

        if ($this->filled(Mailbox::PASSWORD)) {
            $attributes[Mailbox::PASSWORD] = $this->string(Mailbox::PASSWORD)->value();
        }

        return $attributes;
    }

    private function queue(): ?TicketQueue
    {
        return app(QueueList::class)->findByToken(app(BoardContext::class)->organization(), $this->string(self::QUEUE)->value());
    }

    private function mailbox(): ?Mailbox
    {
        return Mailbox::query()->where('organization_id', app(BoardContext::class)->organization()->id)->first();
    }
}
