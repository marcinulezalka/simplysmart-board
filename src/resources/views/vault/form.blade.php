{{-- Wpis sejfu: nazwa, projekt, rodzaj, adres, login, sekret (przy zmianie puste pole zostawia zapisany), notatki
i dostęp każdej osoby zespołu (bez dostępu / podgląd / edycja; bez wpisu wpis widzi zespół projektu). --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\VaultEntry::class)
@php($isNew = ! $entry->exists)
@php($levels = $entry->grants->mapWithKeys(static fn ($grant): array => [$grant->account_id => $grant->level->value])->all())

@section('title', $isNew ? text('board::vault.new') : text('board::vault.edit'))

@section('content')
    <form class="bd-card bd-form" method="POST" action="{{ $isNew ? route($zone . '.vault.store') : route($zone . '.vault.update', $entry->token) }}" autocomplete="off">
        @csrf
        @unless ($isNew)
            @method('PUT')
        @endunless
        <div class="bd-form__grid">
            <x-board::field wide id="name" name="name" :label="text_data($model, 'name')" :value="old('name', $entry->name)" required maxlength="255" />
            <x-board::select id="project" name="project" :label="text_data($model, 'project_id')" :options="$projects->mapWithKeys(static fn ($project): array => [$project->token => $project->code . ' · ' . $project->name])->all()" :selected="old('project', $entry->project?->token)" :placeholder="text('board::projects.none')" />
            <x-board::select id="kind" name="kind" :label="text_data($model, 'kind')" :options="collect($kinds)->mapWithKeys(static fn ($kind): array => [$kind->value => $kind->label()])->all()" :selected="old('kind', $entry->kind->value)" />
            <x-board::field id="url" name="url" :label="text_data($model, 'url')" :value="old('url', $entry->url)" maxlength="500" />
            <x-board::field id="login" name="login" :label="text_data($model, 'login')" :value="old('login', $entry->login)" maxlength="255" autocomplete="off" />
            <div class="bd-field">
                <x-board::field id="secret" name="secret" type="password" :label="text_data($model, 'secret')" autocomplete="new-password" maxlength="5000" :required="$isNew" aria-describedby="secret-hint" />
                @unless ($isNew)
                    <span class="bd-hint" id="secret-hint">{{ text('board::vault.secret_keep') }}</span>
                @endunless
            </div>
            <x-board::textarea wide id="notes" name="notes" :label="text_data($model, 'notes')" :value="old('notes', $entry->notes)" />
            <fieldset class="bd-fieldset bd-form__wide">
                <legend class="bd-label">{{ text('board::vault.grants') }}</legend>
                <p class="bd-hint">{{ text('board::vault.grants_hint') }}</p>
                <div class="bd-form__grid">
                    @foreach ($team as $account)
                        <x-board::select id="grant-{{ $account->getKey() }}" name="grants[{{ $account->getKey() }}]" :label="$account->displayName()" :options="collect(\Simplysmart\Board\Enums\VaultAccessLevel::cases())->mapWithKeys(static fn ($level): array => [$level->value => $level->label()])->all()" :selected="old('grants.' . $account->getKey(), $levels[$account->getKey()] ?? null)" :placeholder="text('board::vault.no_grant')" />
                    @endforeach
                </div>
            </fieldset>
        </div>
        <div class="bd-action-bar">
            <a class="bd-btn bd-btn--subtle" href="{{ $isNew ? route($zone . '.vault.index') : route($zone . '.vault.show', $entry->token) }}">{{ text('board::projects.cancel') }}</a>
            <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Save" />{{ text('board::vault.save') }}</button>
        </div>
    </form>
@endsection
