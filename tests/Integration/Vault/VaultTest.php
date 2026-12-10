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

namespace Simplysmart\Board\Tests\Integration\Vault;

use Carbon\CarbonImmutable;
use LogicException;
use Simplysmart\Board\Enums\VaultAction;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\ProjectMember;
use Simplysmart\Board\Models\VaultAccess;
use Simplysmart\Board\Models\VaultEntry;
use Simplysmart\Board\Models\VaultGrant;
use Simplysmart\Board\Tests\Integration\BoardTestCase;
use Simplysmart\Board\Vault\VaultCipher;
use Simplysmart\Board\Vault\VaultKeyMissing;
use Simplysmart\Board\Vault\VaultLinks;

/**
 * Sejf haseł (etap 5): szyfrowanie kluczem sejfu, widoczność (zespół projektu, dostęp osoby, `vault.manage`),
 * odsłonięcie po PIN-ie z dziennikiem, linki czasowe jednorazowe i zmiana klucza.
 */
final class VaultTest extends BoardTestCase
{
    private const string SECRET = 'Tajne#Haslo-2026';

    private Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        config(['board.vault.key' => VaultCipher::generateKey()]);
        $this->project = new Project();
        $this->project->forceFill(['organization_id' => $this->organization->id, 'name' => 'Sklep B2B', 'code' => 'WEB-1', 'status' => 'active'])->save();
    }

    public function test_manager_saves_entry_with_secret_encrypted_by_vault_key(): void
    {
        $this->signInWithRole('manager');

        $this->post(route('board.vault.store'), [
            'name' => 'Serwer FTP',
            'project' => $this->project->token,
            'kind' => 'ftp',
            'login' => 'ftp-user',
            'secret' => self::SECRET,
        ])->assertRedirect();

        $entry = VaultEntry::query()->sole();
        $this->assertNotSame(self::SECRET, $entry->secret);
        $this->assertSame(self::SECRET, app(VaultCipher::class)->decrypt($entry->secret));
        $this->assertArrayNotHasKey('secret', $entry->toArray());
        $this->assertSame(VaultAction::Updated, VaultAccess::query()->sole()->action);

        $this->put(route('board.vault.update', $entry->token), ['name' => 'Serwer FTP 2', 'project' => $this->project->token, 'kind' => 'ftp', 'secret' => ''])->assertRedirect();
        $this->assertSame(self::SECRET, app(VaultCipher::class)->decrypt($entry->refresh()->secret));
    }

    public function test_developer_sees_only_entries_of_own_projects_or_granted(): void
    {
        $developer = $this->signInWithRole('developer');
        $entry = $this->entry();

        $this->get(route('board.vault.index'))->assertOk()->assertDontSee('Panel klienta');
        $this->get(route('board.vault.show', $entry->token))->assertNotFound();
        $this->post(route('board.vault.reveal', $entry->token), ['pin' => self::PIN], ['Accept' => 'application/json'])->assertNotFound();

        $grant = new VaultGrant();
        $grant->forceFill(['entry_id' => $entry->id, 'account_id' => $developer->id, 'level' => 'view'])->save();
        $this->get(route('board.vault.index'))->assertOk()->assertSee('Panel klienta');
        $this->get(route('board.vault.edit', $entry->token))->assertForbidden();
        $this->get(route('board.vault.create'))->assertForbidden();

        $grant->delete();
        $member = new ProjectMember();
        $member->forceFill(['project_id' => $this->project->id, 'account_id' => $developer->id])->save();
        $this->get(route('board.vault.show', $entry->token))->assertOk()->assertDontSee(self::SECRET);
    }

    public function test_reveal_needs_account_pin_and_logs_every_attempt(): void
    {
        $this->signInWithRole('manager');
        $entry = $this->entry();
        $json = ['Accept' => 'application/json'];

        $this->post(route('board.vault.reveal', $entry->token), ['pin' => '000000'], $json)->assertUnprocessable()->assertJsonMissing(['secret' => self::SECRET]);
        $this->post(route('board.vault.reveal', $entry->token), ['pin' => self::PIN], $json)
            ->assertOk()
            ->assertJson(['secret' => self::SECRET, 'hide_after' => 30])
            ->assertHeader('Cache-Control', 'no-store, private');

        $this->assertSame([VaultAction::PinFailed, VaultAction::Reveal], VaultAccess::query()->orderBy('id')->get()->pluck('action')->all());
    }

    public function test_time_limited_link_opens_once_and_then_expires(): void
    {
        $this->signInWithRole('manager');
        $entry = $this->entry();

        $this->post(route('board.vault.links.store', $entry->token), ['hours' => 25])->assertSessionHasErrors('hours');
        $page = $this->post(route('board.vault.links.store', $entry->token), ['hours' => 1])->assertOk();
        $this->assertSame(1, preg_match('#vault-link/([A-Za-z0-9]{48})#', (string) $page->getContent(), $match));

        $this->get(route('board.vault.link', $match[1]))->assertOk()->assertSee(self::SECRET)->assertHeader('X-Robots-Tag', 'noindex');
        $this->get(route('board.vault.link', $match[1]))->assertStatus(410)->assertDontSee(self::SECRET);
        $this->get(route('board.vault.link', str_repeat('a', 48)))->assertNotFound();

        $this->assertSame(
            [VaultAction::LinkCreated, VaultAction::LinkOpened, VaultAction::LinkExpired],
            VaultAccess::query()->orderBy('id')->get()->pluck('action')->all(),
        );
    }

    public function test_link_expires_after_its_time(): void
    {
        $author = $this->signInWithRole('manager');
        $links = app(VaultLinks::class);
        $token = $links->create($this->entry(), $author, 48, CarbonImmutable::parse('2026-12-10 08:00'));

        $this->assertSame(self::SECRET, $links->open($token, CarbonImmutable::parse('2026-12-11 07:59'))[1] ?? null);

        $late = $links->create($this->entry(), $author, 1, CarbonImmutable::parse('2026-12-10 08:00'));
        $this->assertNull(($links->open($late, CarbonImmutable::parse('2026-12-10 09:00')) ?: [null, 'x'])[1]);
    }

    public function test_reencrypt_moves_entries_to_new_key(): void
    {
        $entry = $this->entry();
        $old = config('board.vault.key');
        config(['board.vault.key' => VaultCipher::generateKey(), 'board.vault.previous_key' => $old]);

        $this->artisan('board:vault:reencrypt')->assertSuccessful();

        $this->assertSame(self::SECRET, app(VaultCipher::class)->decrypt($entry->refresh()->secret));
    }

    public function test_access_log_is_append_only_and_key_is_required(): void
    {
        $this->signInWithRole('manager');
        $this->post(route('board.vault.copied', $this->entry()->token), [], ['Accept' => 'application/json'])->assertOk();

        try {
            VaultAccess::query()->sole()->delete();
            $this->fail('Dziennik sejfu dał się usunąć.');
        } catch (LogicException) {
            $this->assertSame(1, VaultAccess::query()->count());
        }

        config(['board.vault.key' => null]);
        $this->expectException(VaultKeyMissing::class);
        app(VaultCipher::class)->encrypt(self::SECRET);
    }

    private function entry(): VaultEntry
    {
        $entry = new VaultEntry();
        $entry->forceFill([
            'organization_id' => $this->organization->id,
            'project_id' => $this->project->id,
            'name' => 'Panel klienta',
            'kind' => 'panel',
            'secret' => app(VaultCipher::class)->encrypt(self::SECRET),
        ])->save();

        return $entry;
    }
}
