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

    @if ($mailbox->exists)
        @php($filterModel = 'board::' . \Simplysmart\Board\Models\MailboxFilter::class)
        <section class="bd-card bd-card--flush" aria-labelledby="mail-filters">
            <div class="bd-card__header"><h2 class="bd-card__title" id="mail-filters">{{ text('board::mail.filters') }}</h2></div>
            <p class="bd-hint bd-card__body">{{ text('board::mail.filters_lead') }}</p>
            @if ($filters->isEmpty())
                <p class="bd-empty bd-card__body">{{ text('board::mail.filters_empty') }}</p>
            @else
                <div class="bd-table-wrap">
                    <table class="bd-table">
                        <thead><tr><th scope="col">{{ text_data($filterModel, 'mode') }}</th><th scope="col">{{ text_data($filterModel, 'field') }}</th><th scope="col">{{ text_data($filterModel, 'value') }}</th><th scope="col"><span class="bd-visually-hidden">{{ text('board::mail.filter_remove') }}</span></th></tr></thead>
                        <tbody>
                            @foreach ($filters as $filter)
                                <tr>
                                    <td><span @class(['bd-badge', 'bd-badge--danger' => $filter->mode->value === 'exclude'])>{{ text('board::enums.mailbox_filter_mode.' . $filter->mode->value) }}</span></td>
                                    <td class="bd-table__primary">{{ text('board::enums.mailbox_filter_field.' . $filter->field->value) }}</td>
                                    <td class="bd-mono">{{ $filter->value }}</td>
                                    <td>
                                        <form method="POST" action="{{ route($zone . '.settings.mail.filters.destroy', $filter->id) }}" data-bd-confirm>
                                            @csrf
                                            @method('DELETE')
                                            <button class="bd-btn bd-btn--subtle" type="submit" data-bd-confirm-label="{{ text('board::time.confirm') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Delete" />{{ text('board::mail.filter_remove') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <form class="bd-form bd-card__body" method="POST" action="{{ route($zone . '.settings.mail.filters.store') }}" autocomplete="off">
                @csrf
                <div class="bd-form__grid">
                    <x-board::select id="filter_mode" name="mode" :label="text_data($filterModel, 'mode')" :options="$filterModes" :selected="old('mode', 'include')" />
                    <x-board::select id="filter_field" name="field" :label="text_data($filterModel, 'field')" :options="$filterFields" :selected="old('field')" />
                    <x-board::field id="filter_value" name="value" :label="text_data($filterModel, 'value')" :value="old('value')" required maxlength="255" placeholder="@domena.pl" />
                </div>
                <p class="bd-hint">{{ text('board::mail.filter_value_hint') }}</p>
                <div class="bd-action-bar">
                    <button class="bd-btn bd-btn--subtle" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::mail.filter_add') }}</button>
                </div>
            </form>
        </section>
    @endif
@endsection
