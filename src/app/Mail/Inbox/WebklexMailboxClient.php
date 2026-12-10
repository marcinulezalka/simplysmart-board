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

namespace Simplysmart\Board\Mail\Inbox;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use Simplysmart\Board\Contracts\MailboxClient;
use Simplysmart\Board\Enums\MailEncryption;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Polygon\Security\PublicHost;
use Throwable;
use Webklex\PHPIMAP\Client;
use Webklex\PHPIMAP\ClientManager;
use Webklex\PHPIMAP\Folder;
use Webklex\PHPIMAP\Message;

/**
 * Klient IMAP na webklex/php-imap (czyste PHP, bez ext-imap, którego nie ma w PHP 8.4). Przed połączeniem sprawdza,
 * czy host jest publiczny (Security\PublicHost polygonu — DNS mógł się zmienić od zapisu), wymaga ważnego
 * certyfikatu i pobiera wiadomości bez flagi „przeczytane” (`leaveUnread`).
 */
final readonly class WebklexMailboxClient implements MailboxClient
{
    private const int TIMEOUT_SECONDS = 20;

    public function __construct(
        private PublicHost $hosts,
    ) {}

    public function check(Mailbox $mailbox): void
    {
        $this->attempt(function () use ($mailbox): void {
            $this->folder($this->connect($mailbox), $mailbox);
        });
    }

    public function fetch(Mailbox $mailbox, CarbonImmutable $since, int $limit): array
    {
        return $this->attempt(function () use ($mailbox, $since, $limit): array {
            $client = $this->connect($mailbox);
            $messages = $this->folder($client, $mailbox)->query()->since($since)->leaveUnread()->setFetchOrderAsc()->limit($limit)->get();
            $mails = [];

            foreach ($messages as $message) {
                $mail = $message instanceof Message ? $this->toMail($message) : null;

                if ($mail !== null) {
                    $mails[] = $mail;
                }
            }

            $client->disconnect();

            return $mails;
        });
    }

    /**
     * @template T
     *
     * @param callable(): T $action
     * @return T
     *
     * @throws MailboxUnavailable
     */
    private function attempt(callable $action): mixed
    {
        try {
            return $action();
        } catch (MailboxUnavailable $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            throw new MailboxUnavailable($exception->getMessage(), previous: $exception);
        }
    }

    private function connect(Mailbox $mailbox): Client
    {
        if (! $this->hosts->allows($mailbox->host)) {
            throw new MailboxUnavailable(text('board::mail.host_not_public'));
        }

        $client = (new ClientManager())->make([
            'host' => $mailbox->host,
            'port' => $mailbox->port,
            'encryption' => $mailbox->encryption === MailEncryption::None ? false : $mailbox->encryption->value,
            'validate_cert' => true,
            'username' => $mailbox->username,
            'password' => $mailbox->password,
            'protocol' => 'imap',
            'timeout' => self::TIMEOUT_SECONDS,
        ]);
        $client->connect();

        return $client;
    }

    private function folder(Client $client, Mailbox $mailbox): Folder
    {
        return $client->getFolderByPath($mailbox->folder) ?? throw new MailboxUnavailable(text('board::mail.folder_missing', ['folder' => $mailbox->folder]));
    }

    private function toMail(Message $message): ?IncomingMail
    {
        $from = $message->getFrom()->first();
        $email = is_object($from) && isset($from->mail) && is_string($from->mail) ? $from->mail : '';

        if ($email === '') {
            return null;
        }

        $date = $message->getDate()->first();
        $body = $message->hasTextBody() ? $message->getTextBody() : trim(html_entity_decode(strip_tags($message->getHTMLBody()), ENT_QUOTES | ENT_HTML5));

        return new IncomingMail(
            messageId: self::id($message->getMessageId()->first()),
            fromEmail: $email,
            subject: trim($message->getSubject()->toString()),
            body: $body,
            sentAt: $date instanceof DateTimeInterface ? CarbonImmutable::instance($date) : null,
            inReplyTo: self::id($message->getInReplyTo()->first()),
            references: array_values(array_filter(array_map(self::id(...), $message->getReferences()->all()))),
            fromName: isset($from->personal) && is_string($from->personal) && $from->personal !== '' ? $from->personal : null,
        );
    }

    private static function id(mixed $value): ?string
    {
        $id = is_string($value) ? trim($value, " \t<>") : '';

        return $id === '' ? null : $id;
    }
}
