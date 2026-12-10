{{-- Integracja poczty (C11): stan skrzynki (połączona / błąd / niesynchronizowana, ostatnia synchronizacja), formularz
skrzynki IMAP z kolejką nowych zgłoszeń i pasek akcji „Testuj połączenie” i „Synchronizuj teraz”. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\Mailbox::class)

@section('title', text('board::mail.title'))
@section('lead', text('board::mail.lead'))

@section('page-actions')
    <a class="bd-btn bd-btn--subtle" href="{{ route($zone . '.settings.index') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Back" />{{ text('board::layout.sections.settings.label') }}</a>
@endsection

@section('content')
    @if ($mailbox->exists)
        <section class="bd-card" aria-labelledby="mail-state">
            <div class="bd-card__header">
                <h2 class="bd-card__title" id="mail-state">{{ $mailbox->username }}</h2>
                @if ($mailbox->last_error !== null)
                    <span class="bd-badge bd-badge--danger">{{ text('board::mail.state.error') }}</span>
                @elseif ($mailbox->last_synced_at !== null)
                    <span class="bd-badge bd-badge--success">{{ text('board::mail.state.connected') }}</span>
                @else
                    <span class="bd-badge">{{ text('board::mail.state.new') }}</span>
                @endif
            </div>
            <dl class="bd-details">
                <dt>{{ text_data($model, 'queue_id') }}</dt><dd>{{ $mailbox->queue?->name }}</dd>
                <dt>{{ text_data($model, 'last_synced_at') }}</dt><dd>{{ $mailbox->last_synced_at === null ? text('board::mail.never') : local_date($mailbox->last_synced_at, 'LLL') }}</dd>
                @if ($mailbox->last_error !== null)
                    <dt>{{ text_data($model, 'last_error') }}</dt><dd class="bd-mono">{{ $mailbox->last_error }}</dd>
                @endif
            </dl>
            <x-board::messages :fields="['connection']" />
            <div class="bd-action-bar">
                <form method="POST" action="{{ route($zone . '.settings.mail.test') }}">@csrf<button class="bd-btn bd-btn--subtle" type="submit">{{ text('board::mail.test') }}</button></form>
                <form method="POST" action="{{ route($zone . '.settings.mail.sync') }}">@csrf<button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Mail" />{{ text('board::mail.sync') }}</button></form>
            </div>
        </section>
    @endif

    <form class="bd-card bd-form" method="POST" action="{{ route($zone . '.settings.mail.update') }}" autocomplete="off">
        @csrf
        @method('PUT')
        <h2 class="bd-card__title">{{ text('board::mail.mailbox') }}</h2>
        @if ($queues->isEmpty())
            <p class="bd-message bd-message--danger" role="alert">{{ text('board::mail.no_queues') }}</p>
        @endif
        <div class="bd-form__grid">
            <x-board::field id="host" name="host" :label="text_data($model, 'host')" :value="old('host', $mailbox->host)" required maxlength="255" placeholder="imap.example.com" />
            <x-board::select id="encryption" name="encryption" :label="text_data($model, 'encryption')" :options="$encryptions" :selected="old('encryption', $mailbox->encryption?->value ?? '')" required />
            <x-board::field id="port" name="port" type="number" min="1" max="65535" :label="text_data($model, 'port')" :value="old('port', $mailbox->port)" required />
            <x-board::field id="folder" name="folder" :label="text_data($model, 'folder')" :value="old('folder', $mailbox->folder)" required maxlength="100" />
            <x-board::field id="archive_folder" name="archive_folder" :label="text_data($model, 'archive_folder')" :value="old('archive_folder', $mailbox->archive_folder)" maxlength="100" :placeholder="\Simplysmart\Board\Models\Mailbox::DEFAULT_ARCHIVE_FOLDER" />
            <x-board::field id="username" name="username" :label="text_data($model, 'username')" :value="old('username', $mailbox->username)" required maxlength="255" autocomplete="off" />
            <x-board::field id="password" name="password" type="password" :label="text_data($model, 'password')" autocomplete="new-password" maxlength="500" :required="! $mailbox->exists" />
            <x-board::select wide id="queue" name="queue" :label="text_data($model, 'queue_id')" :options="$queues->mapWithKeys(static fn ($queue): array => [$queue->token => $queue->name])->all()" :selected="old('queue', $mailbox->queue?->token)" />
            <label class="bd-check bd-form__wide"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $mailbox->is_active))> {{ text('board::mail.active') }}</label>
        </div>
        <p class="bd-hint">{{ text('board::mail.archive_hint', ['folder' => \Simplysmart\Board\Models\Mailbox::DEFAULT_ARCHIVE_FOLDER]) }}</p>
        @if ($mailbox->exists)
            <p class="bd-hint">{{ text('board::mail.password_keep') }}</p>
        @endif
        <div class="bd-action-bar">
            <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Save" />{{ text('board::mail.save') }}</button>
        </div>
    </form>
@endsection
