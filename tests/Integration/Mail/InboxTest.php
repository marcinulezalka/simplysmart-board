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
use Simplysmart\Board\Enums\MailboxFilterField;
use Simplysmart\Board\Mail\Inbox\SyncMailbox;
use Simplysmart\Board\Models\InboxEntry;
use Simplysmart\Board\Models\Mailbox;
use Simplysmart\Board\Models\MailboxFilter;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Tests\Integration\BoardTestCase;
use Simplysmart\Polygon\Contracts\ImapClient;
use Simplysmart\Polygon\Mail\Imap\ImapMessage;
use Simplysmart\Polygon\Tests\Fixtures\Mail\FakeImapClient;

/**
 * Filtry skrzynki i dziennik Inbox (etap 6, rozszerzenie): bez reguł każdy nowy wątek nadal zakłada zgłoszenie
 * (zachowanie sprzed filtrów); z regułami wystarczy dopasowanie jednej (nadawca, temat albo odbiorca) — niedopasowany
 * wątek trafia tylko do dziennika Inbox (INB-n), do ręcznej rejestracji. Odpowiedzi w wątku pomijają filtry.
 */
final class InboxTest extends BoardTestCase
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

    public function test_mailbox_without_filters_still_opens_a_ticket_and_logs_an_inbox_entry(): void
    {
        $mailbox = $this->mailbox();
        $this->client->mails = [self::mail('abc@klient.pl', 'jan@klient.pl', 'Awaria', 'Nie działa', CarbonImmutable::parse('2026-12-15 09:00'))];

        app(SyncMailbox::class)->sync($mailbox);

        $ticket = Ticket::query()->sole();
        $entry = InboxEntry::query()->sole();
        $this->assertSame('INB-1', $entry->reference());
        $this->assertSame($ticket->id, $entry->ticket_id);
        $this->assertTrue($entry->isRegistered());
        $this->assertSame('jan@klient.pl', $entry->sender_email);
    }

    public function test_unmatched_mail_is_logged_to_inbox_without_opening_a_ticket(): void
    {
        $mailbox = $this->mailbox();
        $this->addFilter($mailbox, MailboxFilterField::Subject, 'Faktura');
        $this->client->mails = [self::mail('xyz@klient.pl', 'jan@klient.pl', 'Awaria serwera', 'Nie działa')];

        $imported = app(SyncMailbox::class)->sync($mailbox);

        $this->assertSame(0, Ticket::query()->count());
        $entry = InboxEntry::query()->sole();
        $this->assertFalse($entry->isRegistered());
        $this->assertSame('Awaria serwera', $entry->subject);
        $this->assertNotNull($imported);

        // Ponowna synchronizacja tego samego maila nie dubluje wpisu Inbox.
        $this->client->mails = [];
        app(SyncMailbox::class)->sync($mailbox);
        $this->assertSame(1, InboxEntry::query()->count());
    }

    public function test_subject_filter_match_opens_a_ticket(): void
    {
        $mailbox = $this->mailbox();
        $this->addFilter($mailbox, MailboxFilterField::Subject, 'faktur');
        $this->client->mails = [self::mail('a1@klient.pl', 'jan@klient.pl', 'Pytanie o fakturę', 'Treść')];

        app(SyncMailbox::class)->sync($mailbox);

        $this->assertSame(1, Ticket::query()->count());
    }

    public function test_sender_filter_match_opens_a_ticket(): void
    {
        $mailbox = $this->mailbox();
        $this->addFilter($mailbox, MailboxFilterField::Sender, '@klient.pl');
        $this->client->mails = [self::mail('a2@klient.pl', 'jan@KLIENT.pl', 'Pytanie', 'Treść')];

        app(SyncMailbox::class)->sync($mailbox);

        $this->assertSame(1, Ticket::query()->count());
    }

    public function test_recipient_filter_match_opens_a_ticket(): void
    {
        $mailbox = $this->mailbox();
        $this->addFilter($mailbox, MailboxFilterField::Recipient, 'sprzedaz@');
        $this->client->mails = [self::mail('a3@klient.pl', 'jan@klient.pl', 'Pytanie', 'Treść', toEmails: ['sprzedaz@firma.pl'])];

        app(SyncMailbox::class)->sync($mailbox);

        $this->assertSame(1, Ticket::query()->count());
    }

    public function test_reply_in_an_existing_thread_bypasses_filters_and_is_not_logged_to_inbox(): void
    {
        $mailbox = $this->mailbox();
        $this->addFilter($mailbox, MailboxFilterField::Subject, 'nigdy-nie-pasuje');
        $this->client->mails = [self::mail('b1@klient.pl', 'jan@klient.pl', 'Awaria', 'Treść')];
        app(SyncMailbox::class)->sync($mailbox);
        $this->assertSame(0, Ticket::query()->count());
        $pending = InboxEntry::query()->sole();

        app(\Simplysmart\Board\Mail\Inbox\RegisterInboxEntry::class)->register($pending->fresh());
        $this->assertSame(1, Ticket::query()->count());

        // Odpowiedź rozpoznana po numerze zgłoszenia w temacie.
        $ticket = Ticket::query()->sole();
        $this->client->mails = [self::mail('b2@klient.pl', 'anna@klient.pl', 'Re: [' . Ticket::NUMBER_PREFIX . $ticket->number . '] Awaria', 'Dalej nie działa')];

        app(SyncMailbox::class)->sync($mailbox);

        $this->assertSame(1, Ticket::query()->count());
        $this->assertSame(1, InboxEntry::query()->count());
        $this->assertSame(2, $ticket->fresh()->messages()->count());
    }

    public function test_owner_registers_a_pending_inbox_entry_as_a_ticket(): void
    {
        $mailbox = $this->mailbox();
        $this->addFilter($mailbox, MailboxFilterField::Subject, 'nigdy-nie-pasuje');
        $this->client->mails = [self::mail('c1@klient.pl', 'jan@klient.pl', 'Pytanie o cennik', 'Ile to kosztuje?')];
        app(SyncMailbox::class)->sync($mailbox);
        $entry = InboxEntry::query()->sole();

        $this->signInWithRole('owner');
        $response = $this->post(route('board.inbox.register', $entry->id));

        $ticket = Ticket::query()->sole();
        $response->assertRedirect(route('board.tickets.show', $ticket->token));
        $this->assertSame('Pytanie o cennik', $ticket->name);
        $this->assertSame($ticket->id, $entry->fresh()->ticket_id);

        $this->post(route('board.inbox.register', $entry->id))->assertNotFound();
    }

    public function test_owner_manages_mailbox_filters(): void
    {
        $this->mailbox();
        $this->signInWithRole('owner');

        $this->post(route('board.settings.mail.filters.store'), ['field' => 'subject', 'value' => 'pilne'])->assertRedirect();
        $filter = MailboxFilter::query()->sole();
        $this->assertSame(MailboxFilterField::Subject, $filter->field);
        $this->assertSame('pilne', $filter->value);

        $this->get(route('board.settings.mail.edit'))->assertOk()->assertSee('pilne');

        $this->delete(route('board.settings.mail.filters.destroy', $filter->id))->assertRedirect();
        $this->assertSame(0, MailboxFilter::query()->count());
    }

    public function test_inbox_index_shows_registered_and_pending_entries(): void
    {
        $mailbox = $this->mailbox();
        $this->addFilter($mailbox, MailboxFilterField::Subject, 'nigdy-nie-pasuje');
        $this->client->mails = [self::mail('d1@klient.pl', 'jan@klient.pl', 'Nie dopasowane', 'Treść')];
        app(SyncMailbox::class)->sync($mailbox);

        $this->signInWithRole('owner');
        $this->get(route('board.inbox.index'))->assertOk()->assertSee('INB-1')->assertSee('Nie dopasowane');
    }

    /**
     * @param list<string> $toEmails
     */
    private static function mail(?string $messageId, string $from, string $subject, string $text, ?CarbonImmutable $sentAt = null, ?string $inReplyTo = null, array $toEmails = []): ImapMessage
    {
        return new ImapMessage(++self::$uid, $messageId, $from, null, $subject, $text, $sentAt, inReplyTo: $inReplyTo, toEmails: $toEmails);
    }

    private function addFilter(Mailbox $mailbox, MailboxFilterField $field, string $value): MailboxFilter
    {
        $filter = new MailboxFilter();
        $filter->forceFill(['mailbox_id' => $mailbox->id, MailboxFilter::FIELD => $field, MailboxFilter::VALUE => $value, 'name' => $field->value . ': ' . $value])->save();

        return $filter;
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
