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

namespace Simplysmart\Board\Models\Concerns;

use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Builder;
use Simplysmart\Polygon\Auth\EmailIndex;

/**
 * Adresy e-mail szyfrowane w bazie (cast `encrypted`) z indeksem ślepym HMAC polygonu (Auth\EmailIndex, adres
 * znormalizowany) w kolumnie obok: przy zapisie zmieniony adres przelicza swój indeks, a wyszukiwanie po adresie idzie
 * po indeksie (`scopeWhereEmail()`), bez odszyfrowywania wierszy. Model podaje pary kolumn w `emailIndexes()`.
 */
trait IndexesEncryptedEmails
{
    /**
     * Kolumny adresów i ich indeksów.
     *
     * @return array<string, string> Kolumna adresu => kolumna indeksu.
     */
    abstract public static function emailIndexes(): array;

    /** Indeks ślepy adresu (pusty adres — null). */
    public static function emailHash(?string $email): ?string
    {
        $email = trim($email ?? '');

        return $email === '' ? null : Container::getInstance()->make(EmailIndex::class)->of($email);
    }

    protected static function bootIndexesEncryptedEmails(): void
    {
        static::saving(static function (self $model): void {
            foreach (static::emailIndexes() as $column => $index) {
                if ($model->isDirty($column)) {
                    $value = $model->getAttribute($column);
                    $model->setAttribute($index, static::emailHash(is_string($value) ? $value : null));
                }
            }
        });
    }

    /**
     * Wiersze z podanym adresem w kolumnie `$column` — po indeksie ślepym.
     *
     * @param Builder<static> $query
     */
    protected function scopeWhereEmail(Builder $query, string $column, string $email): void
    {
        $query->where(static::emailIndexes()[$column], static::emailHash($email));
    }
}
