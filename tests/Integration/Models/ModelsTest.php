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

namespace Simplysmart\Board\Tests\Integration\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Simplysmart\Board\Models\Milestone;
use Simplysmart\Board\Models\Project;
use Simplysmart\Board\Models\ProjectMember;
use Simplysmart\Board\Models\ProjectNote;
use Simplysmart\Board\Models\ProjectStage;
use Simplysmart\Board\Models\Ticket;
use Simplysmart\Board\Models\TicketMessage;
use Simplysmart\Board\Models\TicketQueue;
use Simplysmart\Board\Models\TimeSegment;
use Simplysmart\Board\Models\TimeTask;
use Simplysmart\Polygon\Database\History;
use Tests\TestCase;

/**
 * Modele paczki według listy kontrolnej polygonu (docs/baza-danych.md §13): cast i etykieta (pl, en) każdej kolumny
 * oraz tabela historii z triggerami.
 */
class ModelsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{class-string<Model>}>
     */
    public static function models(): array
    {
        return [
            'project stage' => [ProjectStage::class],
            'project' => [Project::class],
            'project member' => [ProjectMember::class],
            'milestone' => [Milestone::class],
            'project note' => [ProjectNote::class],
            'ticket queue' => [TicketQueue::class],
            'ticket' => [Ticket::class],
            'ticket message' => [TicketMessage::class],
            'time task' => [TimeTask::class],
            'time segment' => [TimeSegment::class],
        ];
    }

    /**
     * @param class-string<Model> $model
     */
    #[DataProvider('models')]
    public function test_every_column_has_a_cast(string $model): void
    {
        $instance = new $model();

        $this->assertSame([], array_values(array_diff(Schema::getColumnListing($instance->getTable()), array_keys($instance->getCasts()))));
    }

    /**
     * @param class-string<Model> $model
     */
    #[DataProvider('models')]
    public function test_every_column_has_a_label_in_each_language(string $model): void
    {
        foreach (['pl', 'en'] as $locale) {
            $this->app->setLocale($locale);

            foreach (Schema::getColumnListing((new $model())->getTable()) as $column) {
                $this->assertStringNotContainsString('data.', text_data('board::' . $model, $column), "{$locale}: {$model}.{$column}");
            }
        }
    }

    /**
     * @param class-string<Model> $model
     */
    #[DataProvider('models')]
    public function test_every_table_has_a_history_table(string $model): void
    {
        $table = (new $model())->getTable();

        $this->assertTrue(Schema::hasTable($table . '_history'));
        $this->assertNotSame([], app(History::class)->trackedColumns($table));
    }
}
