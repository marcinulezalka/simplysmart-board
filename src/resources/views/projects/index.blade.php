{{-- Lista projektów (C2): filtr stanu jako zakładki (`?status=`), tabela — projekt i kod, klient, etap, zespół, termin,
budżet, stan; nazwa projektu prowadzi do widoku projektu. „Nowy projekt” z uprawnieniem `projects.manage`. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($project = \Simplysmart\Board\Models\Project::class)

@section('title', text('board::layout.sections.projects.label'))

@section('page-actions')
    @if (Route::has($zone . '.projects.create') && auth($zone)->user()?->can(\Simplysmart\Board\Enums\BoardPermission::ProjectsManage->value))
        <a class="bd-btn bd-btn--primary" href="{{ route($zone . '.projects.create') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::projects.new') }}</a>
    @endif
@endsection

@section('content')
    <nav class="bd-tabs" aria-label="{{ text('board::projects.filters') }}">
        <a class="bd-tab" href="{{ route($zone . '.projects.index') }}" @if ($status === null) aria-current="page" @endif>{{ text('board::projects.all') }}</a>
        @foreach (\Simplysmart\Board\Enums\ProjectStatus::cases() as $option)
            <a class="bd-tab" href="{{ route($zone . '.projects.index', [\Simplysmart\Board\Enums\ProjectStatus::PARAMETER => $option->value]) }}" @if ($status === $option) aria-current="page" @endif>{{ $option->label() }}</a>
        @endforeach
    </nav>

    @if ($projects->isEmpty())
        <p class="bd-card bd-empty">{{ text('board::projects.empty') }}</p>
    @else
        <div class="bd-card bd-card--flush bd-table-wrap">
            <table class="bd-table">
                <thead>
                    <tr>
                        <th scope="col">{{ text_data('board::' . $project, 'name') }}</th>
                        <th scope="col">{{ text_data('board::' . $project, 'contractor_id') }}</th>
                        <th scope="col">{{ text_data('board::' . $project, 'stage_id') }}</th>
                        <th scope="col">{{ text('board::projects.team') }}</th>
                        <th scope="col">{{ text_data('board::' . $project, 'due_on') }}</th>
                        <th scope="col" class="bd-table__number">{{ text_data('board::' . $project, 'budget') }}</th>
                        <th scope="col">{{ text_data('board::' . $project, 'status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $row)
                        <tr>
                            <td>
                                <a class="bd-table__primary" href="{{ route($zone . '.projects.show', $row->token) }}">{{ $row->name }}</a>
                                <span class="bd-table__meta bd-mono">{{ $row->code }}</span>
                            </td>
                            <td>{{ $row->client?->displayName() ?? text('board::projects.no_client') }}</td>
                            <td>{{ $row->stage?->translatedName() ?? text('board::projects.none') }}</td>
                            <td>
                                <span class="bd-avatars">
                                    @foreach ($row->members as $member)
                                        @if ($member->account !== null)
                                            <x-board::avatar :account="$member->account" small />
                                        @endif
                                    @endforeach
                                </span>
                            </td>
                            <td>{{ $row->due_on === null ? text('board::projects.none') : local_date($row->due_on) }}</td>
                            <td class="bd-table__number">{{ $row->budget === null ? text('board::projects.none') : local_money($row->budget / 100) }}</td>
                            <td><x-board::status-badge :status="$row->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
