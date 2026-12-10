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

namespace Simplysmart\Board\Tests\Integration\Projects;

use Simplysmart\Board\Enums\ProjectStatus;
use Simplysmart\Board\Models\Milestone;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\ProjectNote;
use Simplysmart\Board\Models\ProjectStage;
use Simplysmart\Board\Tests\Integration\BoardTestCase;
use Simplysmart\Polygon\Contractors\ContractorData;
use Simplysmart\Polygon\Contractors\SaveContractor;
use Simplysmart\Polygon\Models\Contractor;

/**
 * Projekty (C2, C3, C10): uprawnienia tras, zakładanie projektu i szkicu, kod unikalny w organizacji, klient i zespół
 * tylko z organizacji, filtr stanu, kamienie milowe, notatki i izolacja organizacji.
 */
class ProjectsTest extends BoardTestCase
{
    public function test_a_manager_creates_a_project_with_a_client_stage_budget_and_team(): void
    {
        $manager = $this->signInWithRole('manager');
        $client = $this->client('Sklep Kowalski');
        $stage = ProjectStage::query()->where(ProjectStage::CODE, 'development')->sole();

        $response = $this->post(route('board.projects.store'), [
            'name' => 'Sklep B2B',
            'code' => 'web-142',
            'client' => $client->token,
            'stage_id' => $stage->id,
            'manager_id' => $manager->id,
            'due_on' => '2027-03-31',
            'budget' => '48 000,50',
            'hourly_rate' => '180',
        ]);
        $response->assertSessionHasNoErrors();

        $project = Project::query()->sole();
        $response->assertRedirect(route('board.projects.show', $project->token));
        $this->assertSame('WEB-142', $project->code);
        $this->assertSame(ProjectStatus::Active, $project->status);
        $this->assertSame(4_800_050, $project->budget);
        $this->assertSame(18_000, $project->hourly_rate);
        $this->assertSame($client->id, $project->contractor_id);
        $this->assertSame([$manager->id], $project->members()->pluck('account_id')->all());

        $this->get(route('board.projects.show', $project->token))->assertOk()->assertSee('Sklep B2B')->assertSee('WEB-142')->assertSee('Sklep Kowalski');
    }

    public function test_save_draft_stores_the_project_as_a_draft(): void
    {
        $this->signInWithRole('manager');

        $this->post(route('board.projects.store'), ['name' => 'Kampania', 'code' => 'MKT-1', 'draft' => '1'])->assertRedirect();

        $this->assertSame(ProjectStatus::Draft, Project::query()->sole()->status);
    }

    public function test_the_code_is_unique_within_the_organization(): void
    {
        $this->signInWithRole('manager');
        $this->post(route('board.projects.store'), ['name' => 'Pierwszy', 'code' => 'WEB-1']);

        $this->from(route('board.projects.create'))->post(route('board.projects.store'), ['name' => 'Drugi', 'code' => 'web-1'])
            ->assertRedirect(route('board.projects.create'))
            ->assertSessionHasErrors('code');

        $this->assertSame(1, Project::query()->count());
    }

    public function test_a_client_or_team_member_from_another_organization_is_rejected(): void
    {
        $this->signInWithRole('manager');
        $foreign = $this->organization('Obca');
        $client = app(SaveContractor::class)->save($foreign, new ContractorData('Obcy klient'));
        $stranger = $this->zoneStaff('obcy@example.com', 'Obcy Ktoś', [$foreign->id => ['developer']]);

        $this->post(route('board.projects.store'), ['name' => 'X', 'code' => 'X-1', 'client' => $client->token, 'members' => [$stranger->getKey()]])
            ->assertSessionHasErrors(['client', 'members']);

        $this->assertSame(0, Project::query()->count());
    }

    public function test_the_list_filters_projects_by_status(): void
    {
        $this->signInWithRole('manager');
        $this->post(route('board.projects.store'), ['name' => 'Aktywny projekt', 'code' => 'A-1']);
        $this->post(route('board.projects.store'), ['name' => 'Szkic projektu', 'code' => 'S-1', 'draft' => '1']);

        $this->get(route('board.projects.index'))->assertOk()->assertSee('Aktywny projekt')->assertSee('Szkic projektu');
        $this->get(route('board.projects.index', ['status' => 'draft']))->assertOk()->assertDontSee('">Aktywny projekt</a>', false)->assertSee('Szkic projektu');
    }

    public function test_a_manager_changes_the_project_status_and_milestones(): void
    {
        $this->signInWithRole('manager');
        $this->post(route('board.projects.store'), ['name' => 'Portal', 'code' => 'P-1']);
        $project = Project::query()->sole();

        $this->put(route('board.projects.update', $project->token), ['name' => 'Portal klienta', 'code' => 'P-1', 'status' => 'on_hold'])->assertRedirect();
        $this->post(route('board.projects.milestones.store', $project->token), ['name' => 'Makiety', 'due_on' => '2027-01-15'])->assertRedirect();
        $milestone = Milestone::query()->sole();
        $this->patch(route('board.projects.milestones.toggle', [$project->token, $milestone->token]))->assertRedirect();

        $project->refresh();
        $this->assertSame('Portal klienta', $project->name);
        $this->assertSame(ProjectStatus::OnHold, $project->status);
        $this->assertTrue($milestone->refresh()->isCompleted());
    }

    public function test_a_developer_sees_projects_and_adds_notes_but_cannot_manage_them(): void
    {
        $project = $this->projectBy('manager');
        $this->post(route('board.auth.logout'));
        $developer = $this->signInWithRole('developer', 'dev@example.com', 'Dawid Developer');

        $this->get(route('board.projects.index'))->assertOk()->assertSee('Portal');
        $this->post(route('board.projects.notes.store', $project->token), ['body' => "Klient prosi o wersję mobilną.\nDo wyceny."])->assertRedirect();
        $this->get(route('board.projects.create'))->assertForbidden();
        $this->post(route('board.projects.store'), ['name' => 'X', 'code' => 'X-9'])->assertForbidden();
        $this->post(route('board.projects.milestones.store', $project->token), ['name' => 'X'])->assertForbidden();

        $note = ProjectNote::query()->sole();
        $this->assertSame($developer->id, $note->author_id);
        $this->get(route('board.projects.show', $project->token))->assertSee('Klient prosi o wersję mobilną.');
    }

    public function test_an_account_without_project_permissions_is_refused(): void
    {
        $this->signInWithRole('guest');

        $this->get(route('board.projects.index'))->assertForbidden();
    }

    public function test_a_project_of_another_organization_is_not_found(): void
    {
        $foreign = $this->organization('Obca');
        $project = new Project();
        $project->forceFill(['organization_id' => $foreign->id, 'name' => 'Cudzy', 'code' => 'C-1'])->save();
        $this->signInWithRole('manager');

        $this->get(route('board.projects.show', $project->token))->assertNotFound();
    }

    private function client(string $name): Contractor
    {
        return app(SaveContractor::class)->save($this->organization, new ContractorData($name));
    }

    private function projectBy(string $role): Project
    {
        $this->signInWithRole($role, 'pm@example.com', 'Paula Manager');
        $this->post(route('board.projects.store'), ['name' => 'Portal', 'code' => 'P-1']);

        return Project::query()->sole();
    }
}
