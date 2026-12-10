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
use Simplysmart\Polygon\Contractors\ContractorData;
use Simplysmart\Polygon\Database\ColumnNames;
use Simplysmart\Polygon\Http\RequestInput;
use Simplysmart\Polygon\Models\Contractor;

/**
 * Formularz klienta (kontrahent polygonu): nazwa, NIP, e-mail, telefon, miasto i notatki; NIP sprawdza i normalizuje
 * Contractors\SaveContractor polygonu. Osoba kontaktowa (opcjonalna) zostaje kontaktem głównym.
 */
final class ClientRequest extends FormRequest
{
    public const string CONTACT_NAME = 'contact_name';

    public const string CONTACT_EMAIL = 'contact_email';

    public const string CONTACT_PHONE = 'contact_phone';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ColumnNames::NAME => ['required', 'string', 'max:255'],
            Contractor::NIP => ['nullable', 'string', 'max:20'],
            Contractor::EMAIL => ['nullable', 'email', 'max:255'],
            Contractor::PHONE => ['nullable', 'string', 'max:40'],
            Contractor::CITY => ['nullable', 'string', 'max:100'],
            Contractor::NOTES => ['nullable', 'string', 'max:5000'],
            self::CONTACT_NAME => ['nullable', 'string', 'max:255'],
            self::CONTACT_EMAIL => ['nullable', 'email', 'max:255'],
            self::CONTACT_PHONE => ['nullable', 'string', 'max:40'],
        ];
    }

    public function toClientData(): ContractorData
    {
        return new ContractorData(
            name: RequestInput::required($this, ColumnNames::NAME),
            nip: RequestInput::text($this, Contractor::NIP),
            city: RequestInput::text($this, Contractor::CITY),
            email: RequestInput::text($this, Contractor::EMAIL),
            phone: RequestInput::text($this, Contractor::PHONE),
            notes: RequestInput::text($this, Contractor::NOTES),
        );
    }
}
