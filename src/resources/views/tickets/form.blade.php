{{-- Nowe zgłoszenie: temat, klient, projekt (klient i kolejka z projektu, gdy pola zostaną puste), kolejka (termin SLA),
priorytet, osoba przypisana, e-mail zgłaszającego (odbiorca odpowiedzi) i treść — pierwsza wiadomość wątku. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\Ticket::class)

@section('title', text('board::tickets.new'))

@section('content')
    <form class="bd-card bd-form" method="POST" action="{{ route($zone . '.tickets.store') }}">
        @csrf
        <div class="bd-form__grid">
            <x-board::field wide id="name" name="name" :label="text_data($model, 'name')" :value="old('name')" required maxlength="255" />
            <x-board::select id="client" name="client" :label="text_data($model, 'contractor_id')" :options="$clients->mapWithKeys(static fn ($client): array => [$client->token => $client->displayName()])->all()" :selected="old('client')" :placeholder="text('board::tickets.none')" />
            <x-board::select id="project" name="project" :label="text_data($model, 'project_id')" :options="$projects->mapWithKeys(static fn ($project): array => [$project->token => $project->code . ' · ' . $project->name])->all()" :selected="old('project', $selectedProject)" :placeholder="text('board::tickets.none')" />
            <x-board::select id="queue_id" name="queue_id" :label="text_data($model, 'queue_id')" :options="$queues->mapWithKeys(static fn ($queue): array => [$queue->id => $queue->name])->all()" :selected="old('queue_id')" :placeholder="text('board::tickets.no_queue')" />
            <x-board::select id="priority" name="priority" :label="text_data($model, 'priority')" :options="collect($priorities)->mapWithKeys(static fn ($priority): array => [$priority->value => $priority->label()])->all()" :selected="old('priority', \Simplysmart\Board\Enums\TicketPriority::Normal->value)" />
            <x-board::select id="assignee_id" name="assignee_id" :label="text_data($model, 'assignee_id')" :options="$team->mapWithKeys(static fn ($account): array => [$account->getKey() => $account->displayName()])->all()" :selected="old('assignee_id')" :placeholder="text('board::tickets.unassigned')" />
            <div class="bd-field">
                <x-board::field id="requester_email" name="requester_email" type="email" :label="text_data($model, 'requester_email')" :value="old('requester_email')" maxlength="255" aria-describedby="requester-hint" />
                <span class="bd-hint" id="requester-hint">{{ text('board::tickets.requester_hint') }}</span>
            </div>
            <x-board::textarea wide id="body" name="body" :label="text_data('board::' . \Simplysmart\Board\Models\TicketMessage::class, 'body')" :value="old('body')" rows="6" required maxlength="{{ \Simplysmart\Board\Models\TicketMessage::BODY_MAX_LENGTH }}" />
        </div>
        <div class="bd-action-bar">
            <a class="bd-btn bd-btn--subtle" href="{{ route($zone . '.tickets.index') }}">{{ text('board::projects.cancel') }}</a>
            <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::tickets.create') }}</button>
        </div>
    </form>
@endsection
