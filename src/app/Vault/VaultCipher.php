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

use Illuminate\Config\Repository;
use Illuminate\Encryption\Encrypter;

/**
 * Szyfrowanie sekretów sejfu osobnym kluczem `board.vault.key` (`BOARD_VAULT_KEY`, `base64:` + 32 bajty, AES-256-GCM),
 * nie APP_KEY: zmiana klucza aplikacji nie niszczy wpisów, a zrzut bazy bez klucza nic nie odsłania. Klucz poprzedni
 * (`BOARD_VAULT_PREVIOUS_KEY`) czyta tylko komenda `board:vault:reencrypt`.
 */
final readonly class VaultCipher
{
    public const string CIPHER = 'aes-256-gcm';

    public const string KEY_PREFIX = 'base64:';

    public function __construct(
        private Repository $config,
    ) {}

    /**
     * @throws VaultKeyMissing
     */
    public function encrypt(#[\SensitiveParameter] string $secret): string
    {
        return $this->encrypter()->encryptString($secret);
    }

    /**
     * @throws VaultKeyMissing
     */
    public function decrypt(string $payload): string
    {
        return $this->encrypter()->decryptString($payload);
    }

    public function hasKey(): bool
    {
        return self::keyBytes($this->config->get('board.vault.key')) !== null;
    }

    /**
     * @throws VaultKeyMissing
     */
    public function encrypter(string $configKey = 'board.vault.key'): Encrypter
    {
        $key = self::keyBytes($this->config->get($configKey)) ?? throw new VaultKeyMissing("Brak klucza sejfu [{$configKey}].");

        return new Encrypter($key, self::CIPHER);
    }

    /**
     * Nowy klucz w formacie `.env` (`base64:…`).
     */
    public static function generateKey(): string
    {
        return self::KEY_PREFIX . base64_encode(Encrypter::generateKey(self::CIPHER));
    }

    private static function keyBytes(mixed $value): ?string
    {
        if (! is_string($value) || ! str_starts_with($value, self::KEY_PREFIX)) {
            return null;
        }

        $bytes = base64_decode(substr($value, strlen(self::KEY_PREFIX)), true);

        return is_string($bytes) && Encrypter::supported($bytes, self::CIPHER) ? $bytes : null;
    }
}
