{{-- Kolejka zgłoszeń: nazwa, źródło, zegar SLA, czasy SLA w godzinach (puste — bez terminu) i stan aktywności. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\TicketQueue::class)
@php($isNew = ! $queue->exists)
@php($toHours = static fn (?int $minutes): ?int => $minutes === null ? null : intdiv($minutes, 60))

@section('title', $isNew ? text('board::settings.queues.new') : text('board::settings.queues.edit'))

@section('content')
    <form class="bd-card bd-form" method="POST" action="{{ $isNew ? route($zone . '.settings.queues.store') : route($zone . '.settings.queues.update', $queue->token) }}">
        @csrf
        @unless ($isNew)
            @method('PUT')
        @endunless
        <div class="bd-form__grid">
            <x-board::field wide id="name" name="name" :label="text_data($model, 'name')" :value="old('name', $queue->name)" required maxlength="255" />
            <x-board::select id="source" name="source" :label="text_data($model, 'source')" :options="collect(\Simplysmart\Board\Enums\QueueSource::cases())->mapWithKeys(static fn ($source): array => [$source->value => $source->label()])->all()" :selected="old('source', $queue->source->value)" />
            <x-board::select id="sla_clock" name="sla_clock" :label="text_data($model, 'sla_clock')" :options="collect(\Simplysmart\Board\Enums\SlaClock::cases())->mapWithKeys(static fn ($clock): array => [$clock->value => $clock->label()])->all()" :selected="old('sla_clock', $queue->sla_clock->value)" />
            <x-board::field id="sla_response_hours" name="sla_response_hours" type="number" min="1" max="{{ \Simplysmart\Board\Models\TicketQueue::SLA_MAX_HOURS }}" :label="text_data($model, 'sla_response_minutes') . ' (h)'" :value="old('sla_response_hours', $toHours($queue->sla_response_minutes))" />
            <x-board::field id="sla_resolve_hours" name="sla_resolve_hours" type="number" min="1" max="{{ \Simplysmart\Board\Models\TicketQueue::SLA_MAX_HOURS }}" :label="text_data($model, 'sla_resolve_minutes') . ' (h)'" :value="old('sla_resolve_hours', $toHours($queue->sla_resolve_minutes))" />
            <p class="bd-hint bd-form__wide">{{ text('board::settings.queues.hours') }}</p>
            <label class="bd-check bd-form__wide"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $queue->exists ? $queue->is_active : true))>{{ text('board::settings.queues.active') }}</label>
        </div>
        <div class="bd-action-bar">
            <a class="bd-btn bd-btn--subtle" href="{{ route($zone . '.settings.index') }}">{{ text('board::projects.cancel') }}</a>
            <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Save" />{{ text('board::settings.queues.save') }}</button>
        </div>
    </form>
@endsection
