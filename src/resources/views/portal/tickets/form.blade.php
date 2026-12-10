{{-- Portal klienta: nowe zgłoszenie — temat, projekt klienta (opcjonalnie) i opis. --}}
@extends('board::layouts.portal')
@php($zone = \Simplysmart\Board\Providers\ClientPortalServiceProvider::ZONE)

@section('title', text('board::tickets.new'))

@section('content')
    <form class="bd-card bd-form" method="POST" action="{{ route($zone . '.tickets.store') }}">
        @csrf
        <div class="bd-form__grid">
            <x-board::field wide id="name" name="name" :label="text('board::portal.subject')" :value="old('name')" required maxlength="255" />
            <x-board::select wide id="project" name="project" :label="text_data('board::' . \Simplysmart\Board\Models\Ticket::class, 'project_id')" :options="$projects->mapWithKeys(static fn ($project): array => [$project->token => $project->code . ' · ' . $project->name])->all()" :selected="old('project')" :placeholder="text('board::tickets.none')" />
            <x-board::textarea wide id="body" name="body" :label="text('board::portal.body')" :value="old('body')" rows="8" required maxlength="{{ \Simplysmart\Board\Models\TicketMessage::BODY_MAX_LENGTH }}" />
        </div>
        <div class="bd-action-bar">
            <a class="bd-btn bd-btn--subtle" href="{{ route($zone . '.dashboard') }}">{{ text('board::projects.cancel') }}</a>
            <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Send" />{{ text('board::portal.send') }}</button>
        </div>
    </form>
@endsection
