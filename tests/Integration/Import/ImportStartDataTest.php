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

namespace Simplysmart\Board\Tests\Integration\Import;

use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Tests\Integration\BoardTestCase;
use Simplysmart\Polygon\Models\Contractor;

/**
 * Import danych startowych (etap 7): klienci i projekty z CSV, ponowny import bez duplikatów, próba bez zapisu
 * i odrzucenie całego pliku przy błędnym wierszu.
 */
final class ImportStartDataTest extends BoardTestCase
{
    public function test_import_creates_clients_and_projects_once(): void
    {
        $file = $this->csv("\u{FEFF}client;nip;email;contact;project_code;project_name;status;due_on;budget\n"
            . "Sklep Kowalski;525-000-00-09;biuro@kowalski.test;Jan Kowalski;web-1;Sklep B2B;active;2027-03-31;12 500,50\n"
            . "Sklep Kowalski;5250000009;;;APP-2;Aplikacja;on_hold;;\n"
            . "Hurtownia Nowak;;;;;;;;\n");

        $this->artisan('board:import', ['file' => $file, '--organization' => $this->organization->id, '--dry-run' => true])->assertSuccessful();
        $this->assertSame(0, Project::query()->count());

        $this->artisan('board:import', ['file' => $file, '--organization' => 'Zespół'])
            ->expectsOutputToContain('Klienci nowi: 2, projekty nowe: 2, pominięte (kod już jest): 0.')
            ->assertSuccessful();
        $this->artisan('board:import', ['file' => $file, '--organization' => $this->organization->id])
            ->expectsOutputToContain('Klienci nowi: 0, projekty nowe: 0, pominięte (kod już jest): 2.')
            ->assertSuccessful();

        $project = Project::query()->where('code', 'WEB-1')->sole();
        $this->assertSame(1250050, $project->budget);
        $this->assertSame('2027-03-31', $project->due_on?->toDateString());
        $this->assertSame(2, Contractor::query()->where('organization_id', $this->organization->id)->count());
        $this->assertSame($project->contractor_id, Project::query()->where('code', 'APP-2')->sole()->contractor_id);
    }

    public function test_invalid_row_rejects_whole_file(): void
    {
        $file = $this->csv("client,nip,project_code,project_name,status\nSklep,,WEB-1,Sklep,active\n,,WEB-2,Bez klienta,zly\nFirma,123,,,\n");

        $this->artisan('board:import', ['file' => $file, '--organization' => $this->organization->id])->expectsOutputToContain('Wiersz 3')->expectsOutputToContain('Wiersz 4')->assertFailed();
        $this->assertSame(0, Project::query()->count());
        $this->artisan('board:import', ['file' => $file, '--organization' => 'Nieznana'])->assertFailed();
    }

    private function csv(string $contents): string
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'board-import');
        file_put_contents($path, $contents);

        return $path;
    }
}
