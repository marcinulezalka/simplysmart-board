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

namespace Simplysmart\Board\Tests\Integration\Mail;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Simplysmart\Board\Enums\MessageDirection;
use Simplysmart\Board\Enums\TicketStatus;
use Simplysmart\Board\Jobs\SyncMailboxJob;
use Simplysmart\Board\Mail\Inbox\SyncMailbox;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Tests\Integration\BoardTestCase;
use Simplysmart\Polygon\Contracts\ImapClient;
use Simplysmart\Polygon\Mail\Imap\ImapMessage;
use Simplysmart\Polygon\Mail\Imap\ImapUnavailable;
use Simplysmart\Polygon\Tests\Fixtures\Mail\FakeImapClient;

/**
 * Integracja poczty (etap 6): import bez duplikatów, odpowiedzi w wątku (nagłówki i numer w temacie), stan
 * synchronizacji, ekran C11 (host publiczny, test połączenia, synchronizacja na kolejce) i przycisk „Z poczty (n)”.
 */
final class MailInboxTest extends BoardTestCase
{
    private const string PUBLIC_HOST = '93.184.216.34';

    private TicketQueue $queue;

    private static int $uid = 0;

    private FakeImapClient $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->queue = new TicketQueue();
        $this->queue->forceFill(['organization_id' => $this->organization->id, 'name' => 'Poczta', 'source' => 'email', 'sla_resolve_minutes' => 480, 'sla_clock' => 'calendar'])->save();
        $this->client = new FakeImapClient();
        $this->app->instance(ImapClient::class, $this->client);
    }

    public function test_same_mail_synced_twice_opens_one_ticket(): void
    {
        $mailbox = $this->mailbox();
        $this->client->mails = [self::mail('abc@klient.pl', 'jan@klient.pl', 'Nie działa sklep', 'Proszę o pomoc.', CarbonImmutable::parse('2026-12-10 09:00'))];

        $this->assertSame(1, app(SyncMailbox::class)->sync($mailbox));
        $this->assertSame(0, app(SyncMailbox::class)->sync($mailbox));

        $ticket = Ticket::query()->sole();
        $this->assertSame('Nie działa sklep', $ticket->name);
        $this->assertSame('jan@klient.pl', $ticket->requester_email);
        $this->assertSame($this->queue->id, $ticket->queue_id);
        $this->assertNotNull($ticket->sla_due_at);
        $this->assertSame('abc@klient.pl', TicketMessage::query()->sole()->message_id);
        $this->assertNotNull($mailbox->refresh()->last_synced_at);
    }

    public function test_reply_joins_thread_by_headers_or_number_and_reopens_ticket(): void
    {
        $mailbox = $this->mailbox();
        $this->client->mails = [self::mail('first@klient.pl', 'jan@klient.pl', 'Awaria', 'Treść')];
        app(SyncMailbox::class)->sync($mailbox);
        $ticket = Ticket::query()->sole();
        $ticket->forceFill(['status' => TicketStatus::Waiting])->save();
        $outgoing = new TicketMessage();
        $outgoing->forceFill(['ticket_id' => $ticket->id, 'direction' => MessageDirection::Outgoing, 'body' => 'Sprawdzamy', 'name' => 'Sprawdzamy', 'message_id' => 'reply@board.test'])->save();

        $this->client->mails = [
            self::mail('second@klient.pl', 'jan@klient.pl', 'Re: Awaria', 'Dalej nie działa', inReplyTo: 'reply@board.test'),
            self::mail(null, 'anna@klient.pl', 'Re: [ZG-1] Awaria', 'Dopisuję się'),
        ];
        $this->assertSame(2, app(SyncMailbox::class)->sync($mailbox));
        $this->assertSame(0, app(SyncMailbox::class)->sync($mailbox));

        $this->assertSame(1, Ticket::query()->count());
        $this->assertSame(TicketStatus::Open, $ticket->refresh()->status);
        $this->assertSame(4, TicketMessage::query()->count());
    }

    public function test_mail_body_is_encrypted_at_rest_and_processed_mail_goes_to_the_archive_folder(): void
    {
        $mailbox = $this->mailbox();
        $mailbox->forceFill([Mailbox::ARCHIVE_FOLDER => 'Archiwum/Zgłoszenia'])->save();
        $this->client->mails = [self::mail('tajne@klient.pl', 'jan@klient.pl', 'Hasło', 'Moje hasło to Lato2026')];

        app(SyncMailbox::class)->sync($mailbox);

        $message = TicketMessage::query()->sole();
        $this->assertSame('Moje hasło to Lato2026', $message->body);
        $this->assertStringNotContainsString('Lato2026', (string) DB::table(TicketMessage::TABLE)->value(TicketMessage::BODY));
        $this->assertSame(['Archiwum/Zgłoszenia' => [$this->client->mails[0]->uid]], $this->client->moved);
    }

    public function test_processed_mail_goes_to_the_default_archive_when_the_mailbox_has_none(): void
    {
        $mailbox = $this->mailbox();
        $this->client->mails = [self::mail('domyslne@klient.pl', 'jan@klient.pl', 'Pytanie', 'Treść')];

        app(SyncMailbox::class)->sync($mailbox);

        $this->assertSame([Mailbox::DEFAULT_ARCHIVE_FOLDER => [$this->client->mails[0]->uid]], $this->client->moved);
    }

    public function test_sender_addresses_are_encrypted_at_rest_and_found_by_their_index(): void
    {
        $this->client->mails = [self::mail('adres@klient.pl', 'Jan@Klient.pl', 'Awaria', 'Treść')];

        app(SyncMailbox::class)->sync($this->mailbox());

        $ticket = Ticket::query()->sole();
        $this->assertSame('Jan@Klient.pl', $ticket->requester_email);
        $this->assertStringNotContainsString('klient.pl', strtolower((string) DB::table(Ticket::TABLE)->value(Ticket::REQUESTER_EMAIL)));
        $this->assertStringNotContainsString('klient.pl', strtolower((string) DB::table(TicketMessage::TABLE)->value(TicketMessage::SENDER_EMAIL)));
        $this->assertSame($ticket->id, Ticket::query()->whereEmail(Ticket::REQUESTER_EMAIL, 'jan@klient.pl')->value('id'));
        $this->assertSame(1, TicketMessage::query()->whereEmail(TicketMessage::SENDER_EMAIL, 'jan@klient.pl')->count());
    }

    public function test_plain_addresses_saved_before_encryption_are_encrypted_by_the_command(): void
    {
        $this->client->mails = [self::mail('stary@klient.pl', 'jan@klient.pl', 'Awaria', 'Treść')];
        app(SyncMailbox::class)->sync($this->mailbox());
        DB::table(Ticket::TABLE)->update([Ticket::REQUESTER_EMAIL => 'jan@klient.pl', Ticket::REQUESTER_EMAIL_HASH => null]);

        $this->artisan('board:emails:encrypt')->assertSuccessful();
        $this->artisan('board:emails:encrypt')->expectsOutputToContain('0')->assertSuccessful();

        $this->assertNotSame('jan@klient.pl', DB::table(Ticket::TABLE)->value(Ticket::REQUESTER_EMAIL));
        $this->assertSame('jan@klient.pl', Ticket::query()->sole()->requester_email);
        $this->assertSame(1, Ticket::query()->whereEmail(Ticket::REQUESTER_EMAIL, 'jan@klient.pl')->count());
    }

    public function test_failed_sync_keeps_error_on_mailbox(): void
    {
        $mailbox = $this->mailbox();
        $this->client->error = 'Logowanie odrzucone';

        try {
            app(SyncMailbox::class)->sync($mailbox);
            $this->fail('Synchronizacja nie zgłosiła błędu skrzynki.');
        } catch (ImapUnavailable) {
            $this->assertSame('Logowanie odrzucone', $mailbox->refresh()->last_error);
            $this->assertNull($mailbox->last_synced_at);
        }
    }

    public function test_owner_configures_mailbox_on_public_host_only(): void
    {
        $this->signInWithRole('owner');
        $form = ['host' => '127.0.0.1', 'port' => 993, 'encryption' => 'ssl', 'username' => 'zgloszenia@welcon.test', 'password' => 'haslo-imap', 'folder' => 'INBOX', 'queue' => $this->queue->token, 'is_active' => 1];

        $this->put(route('board.settings.mail.update'), $form)->assertSessionHasErrors('host');
        $this->put(route('board.settings.mail.update'), [...$form, 'host' => self::PUBLIC_HOST, 'encryption' => ''])->assertSessionHasErrors('encryption');
        $this->put(route('board.settings.mail.update'), [...$form, 'host' => self::PUBLIC_HOST])->assertRedirect(route('board.settings.mail.edit'));

        $mailbox = Mailbox::query()->sole();
        $this->assertSame('haslo-imap', $mailbox->password);
        $this->assertSame('haslo-imap', Crypt::decryptString((string) DB::table('board_mailboxes')->value('password')));
        $this->put(route('board.settings.mail.update'), [...$form, 'host' => self::PUBLIC_HOST, 'password' => ''])->assertRedirect();
        $this->assertSame('haslo-imap', $mailbox->refresh()->password);

        $this->post(route('board.settings.mail.test'))->assertSessionHasNoErrors();
        $this->client->error = 'Brak połączenia z serwerem';
        $this->post(route('board.settings.mail.test'))->assertSessionHasErrors('connection');
        $this->assertSame('Brak połączenia z serwerem', $mailbox->refresh()->last_error);

        Queue::fake();
        $this->post(route('board.settings.mail.sync'))->assertRedirect();
        Queue::assertPushed(SyncMailboxJob::class, static fn(SyncMailboxJob $job): bool => $job->mailboxId === $mailbox->id);
        $this->get(route('board.settings.mail.edit'))->assertOk()->assertSee('zgloszenia@welcon.test')->assertDontSee('haslo-imap');
    }

    public function test_tickets_list_shows_new_tickets_from_mail_and_developer_cannot_configure(): void
    {
        $mailbox = $this->mailbox();
        $this->client->mails = [self::mail('abc@klient.pl', 'jan@klient.pl', 'Pytanie', 'Treść')];
        app(SyncMailbox::class)->sync($mailbox);

        $this->signInWithRole('developer');

        $this->get(route('board.tickets.index'))->assertOk()->assertSee('Z poczty (1)');
        $this->get(route('board.settings.mail.edit'))->assertForbidden();
    }

    public function test_command_queues_active_mailboxes(): void
    {
        Queue::fake();
        $mailbox = $this->mailbox();

        $this->artisan('board:mail:sync')->assertSuccessful();

        Queue::assertPushed(SyncMailboxJob::class, static fn(SyncMailboxJob $job): bool => $job->mailboxId === $mailbox->id);
    }

    private static function mail(?string $messageId, string $from, string $subject, string $text, ?CarbonImmutable $sentAt = null, ?string $inReplyTo = null): ImapMessage
    {
        return new ImapMessage(++self::$uid, $messageId, $from, null, $subject, $text, $sentAt, inReplyTo: $inReplyTo);
    }

    private function mailbox(): Mailbox
    {
        $mailbox = new Mailbox();
        $mailbox->forceFill([
            'organization_id' => $this->organization->id,
            'queue_id' => $this->queue->id,
            'name' => 'zgloszenia@welcon.test',
            'host' => self::PUBLIC_HOST,
            'port' => 993,
            'encryption' => 'ssl',
            'username' => 'zgloszenia@welcon.test',
            'password' => 'haslo-imap',
        ])->save();

        return $mailbox;
    }
}
