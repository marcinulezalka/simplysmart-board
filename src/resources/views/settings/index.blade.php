{{-- Ustawienia strefy (C12): karta „Zasady sejfu” (każda zasada włączona na stałe) i karta „Kolejki zgłoszeń” — nazwa, źródło, SLA (pierwsza odpowiedź / rozwiązanie, zegar),
stan; „Nowa kolejka”. karta „Integracja poczty” (skrzynka i ostatnia synchronizacja, → C11). --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\TicketQueue::class)
@php($hours = static fn (?int $minutes): string => $minutes === null ? text('board::tickets.none') : \Simplysmart\Board\Support\Duration::short($minutes))

@section('title', text('board::layout.sections.settings.label'))

@section('content')
    <section class="bd-card" aria-labelledby="vault-rules">
        <h2 class="bd-card__title" id="vault-rules">{{ text('board::vault.rules.title') }}</h2>
        <ul class="bd-list">
            @foreach ([text('board::vault.rules.pin'), text('board::vault.rules.hide', ['seconds' => \Simplysmart\Board\Http\Controllers\VaultController::HIDE_AFTER_SECONDS]), text('board::vault.rules.links'), text('board::vault.rules.log')] as $rule)
                <li class="bd-list__item"><span class="bd-list__text">{{ $rule }}</span><span class="bd-badge bd-badge--success">{{ text('board::vault.rules.on') }}</span></li>
            @endforeach
        </ul>
    </section>

    <section class="bd-card" aria-labelledby="mail-title">
        <div class="bd-card__header">
            <h2 class="bd-card__title" id="mail-title">{{ text('board::mail.title') }}</h2>
            <a class="bd-btn" href="{{ route($zone . '.settings.mail.edit') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Mail" />{{ text('board::mail.configure') }}</a>
        </div>
        <p class="bd-text">{{ $mailbox === null ? text('board::mail.settings_none') : text('board::mail.settings_card', ['mailbox' => $mailbox->username, 'at' => $mailbox->last_synced_at === null ? text('board::mail.never') : local_date($mailbox->last_synced_at, 'LLL')]) }}</p>
    </section>

    <section class="bd-card" aria-labelledby="portal-title">
        <div class="bd-card__header">
            <h2 class="bd-card__title" id="portal-title">{{ text('board::portal.access.title') }}</h2>
            <a class="bd-btn" href="{{ route($zone . '.settings.portal.index') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Person" />{{ text('board::portal.access.grant') }}</a>
        </div>
        <p class="bd-text">{{ text('board::portal.access.card') }}</p>
    </section>

    <section class="bd-card bd-card--flush" aria-labelledby="queues-title">
        <div class="bd-card__header">
            <h2 class="bd-card__title" id="queues-title">{{ text('board::settings.queues.title') }}</h2>
            <a class="bd-btn" href="{{ route($zone . '.settings.queues.create') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::settings.queues.new') }}</a>
        </div>
        @if ($queues->isEmpty())
            <p class="bd-empty bd-card__body">{{ text('board::settings.queues.empty') }}</p>
        @else
            <div class="bd-table-wrap">
                <table class="bd-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ text_data($model, 'name') }}</th>
                            <th scope="col">{{ text_data($model, 'source') }}</th>
                            <th scope="col">{{ text('board::tickets.sla.title') }}</th>
                            <th scope="col">{{ text_data($model, 'sla_clock') }}</th>
                            <th scope="col"><span class="bd-visually-hidden">{{ text('board::settings.queues.edit') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($queues as $queue)
                            <tr>
                                <td>
                                    <span class="bd-table__primary">{{ $queue->name }}</span>
                                    @unless ($queue->is_active)
                                        <span class="bd-badge">{{ text('board::settings.queues.inactive') }}</span>
                                    @endunless
                                </td>
                                <td>{{ $queue->source->label() }}</td>
                                <td>{{ text('board::settings.queues.sla_value', ['response' => $hours($queue->sla_response_minutes), 'resolve' => $hours($queue->sla_resolve_minutes)]) }}</td>
                                <td>{{ $queue->sla_clock->label() }}</td>
                                <td class="bd-table__number"><a class="bd-btn bd-btn--subtle bd-btn--icon" href="{{ route($zone . '.settings.queues.edit', $queue->token) }}" aria-label="{{ text('board::settings.queues.edit') }}: {{ $queue->name }}" title="{{ text('board::settings.queues.edit') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Edit" /></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
