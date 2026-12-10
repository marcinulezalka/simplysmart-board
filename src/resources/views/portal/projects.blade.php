{{-- Portal klienta: projekty klienta — kod, nazwa, stan i termin. --}}
@extends('board::layouts.portal')
@php($model = 'board::' . \Simplysmart\Board\Models\Project::class)

@section('title', text('board::layout.sections.projects.label'))

@section('content')
    @if ($projects->isEmpty())
        <p class="bd-card bd-empty">{{ text('board::portal.no_projects') }}</p>
    @else
        <div class="bd-card bd-card--flush">
            <div class="bd-table-wrap">
                <table class="bd-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ text_data($model, 'code') }}</th>
                            <th scope="col">{{ text_data($model, 'name') }}</th>
                            <th scope="col">{{ text_data($model, 'status') }}</th>
                            <th scope="col">{{ text_data($model, 'due_on') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td class="bd-mono">{{ $project->code }}</td>
                                <td class="bd-table__primary">{{ $project->name }}</td>
                                <td><x-board::status-badge :status="$project->status" /></td>
                                <td>{{ $project->due_on === null ? text('board::tickets.none') : local_date($project->due_on, 'L') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
