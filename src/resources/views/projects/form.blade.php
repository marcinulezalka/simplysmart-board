{{-- Formularz projektu (C10): nowy projekt — „Zapisz szkic” (`draft=1`) albo „Utwórz projekt”; istniejący — stan
z listy i „Zapisz zmiany”. Pola: nazwa, kod, klient (token kontrahenta), opiekun, etap, kolejka zgłoszeń, terminy, budżet i stawka
w złotych, zespół, opis. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\Project::class)
@php($isNew = ! $project->exists)
@php($memberIds = array_map('intval', (array) old('members', $project->members->pluck('account_id')->all())))

@section('title', $isNew ? text('board::projects.new') : text('board::projects.edit'))

@section('content')
    <form class="bd-card bd-form" method="POST" action="{{ $isNew ? route($zone . '.projects.store') : route($zone . '.projects.update', $project->token) }}">
        @csrf
        @unless ($isNew)
            @method('PUT')
        @endunless
        <div class="bd-form__grid">
            <x-board::field wide id="name" name="name" :label="text_data($model, 'name')" :value="old('name', $project->name)" required maxlength="255" />
            <div class="bd-field">
                <x-board::field id="code" name="code" :label="text_data($model, 'code')" :value="old('code', $project->code)" required maxlength="{{ \Simplysmart\Board\Models\Project::CODE_MAX_LENGTH }}" autocapitalize="characters" aria-describedby="code-hint" />
                <span class="bd-hint" id="code-hint">{{ text('board::projects.code_hint') }}</span>
            </div>
            <x-board::select id="client" name="client" :label="text_data($model, 'contractor_id')" :options="$clients->mapWithKeys(static fn ($client): array => [$client->token => $client->displayName()])->all()" :selected="old('client', $project->client?->token)" :placeholder="text('board::projects.no_client')" />
            <x-board::select id="manager_id" name="manager_id" :label="text_data($model, 'manager_id')" :options="$team->mapWithKeys(static fn ($account): array => [$account->getKey() => $account->displayName()])->all()" :selected="old('manager_id', $project->manager_id)" :placeholder="text('board::projects.none')" />
            <x-board::select id="stage_id" name="stage_id" :label="text_data($model, 'stage_id')" :options="$stages->mapWithKeys(static fn ($stage): array => [$stage->id => $stage->translatedName()])->all()" :selected="old('stage_id', $project->stage_id)" :placeholder="text('board::projects.none')" />
            <x-board::select id="queue_id" name="queue_id" :label="text_data($model, 'queue_id')" :options="$queues->mapWithKeys(static fn ($queue): array => [$queue->id => $queue->name])->all()" :selected="old('queue_id', $project->queue_id)" :placeholder="text('board::projects.none')" />
            @unless ($isNew)
                <x-board::select id="status" name="status" :label="text_data($model, 'status')" :options="collect(\Simplysmart\Board\Enums\ProjectStatus::cases())->mapWithKeys(static fn ($status): array => [$status->value => $status->label()])->all()" :selected="old('status', $project->status->value)" />
            @endunless
            <x-board::field id="starts_on" name="starts_on" type="date" :label="text_data($model, 'starts_on')" :value="old('starts_on', $project->starts_on?->format('Y-m-d'))" />
            <x-board::field id="due_on" name="due_on" type="date" :label="text_data($model, 'due_on')" :value="old('due_on', $project->due_on?->format('Y-m-d'))" />
            <x-board::field id="budget" name="budget" inputmode="decimal" :label="text_data($model, 'budget')" :value="old('budget', $project->budget === null ? null : number_format($project->budget / 100, 2, ',', ''))" :placeholder="text('board::projects.amount_hint')" />
            <x-board::field id="hourly_rate" name="hourly_rate" inputmode="decimal" :label="text_data($model, 'hourly_rate')" :value="old('hourly_rate', $project->hourly_rate === null ? null : number_format($project->hourly_rate / 100, 2, ',', ''))" :placeholder="text('board::projects.amount_hint')" />
            <fieldset class="bd-fieldset bd-form__wide">
                <legend class="bd-label">{{ text('board::projects.team') }}</legend>
                <div class="bd-checks">
                    @foreach ($team as $account)
                        <label class="bd-check"><input type="checkbox" name="members[]" value="{{ $account->getKey() }}" @checked(in_array($account->getKey(), $memberIds, true))>{{ $account->displayName() }}</label>
                    @endforeach
                </div>
                @error('members')
                    <span class="bd-hint bd-hint--danger">{{ $message }}</span>
                @enderror
            </fieldset>
            <x-board::textarea wide id="description" name="description" :label="text_data($model, 'description')" :value="old('description', $project->description)" />
        </div>
        <div class="bd-action-bar">
            <a class="bd-btn bd-btn--subtle" href="{{ $isNew ? route($zone . '.projects.index') : route($zone . '.projects.show', $project->token) }}">{{ text('board::projects.cancel') }}</a>
            @if ($isNew)
                <button class="bd-btn" type="submit" name="draft" value="1"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Save" />{{ text('board::projects.save_draft') }}</button>
                <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::projects.create') }}</button>
            @else
                <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Save" />{{ text('board::projects.save') }}</button>
            @endif
        </div>
    </form>
@endsection
