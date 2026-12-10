{{-- Widok zgłoszenia (C5): nagłówek z numerem, priorytetem, SLA i stanem; „Rozwiąż” / „Otwórz ponownie”; wątek
korespondencji (odpowiedzi, wiadomości zgłaszającego, notatki wewnętrzne), pole odpowiedzi z wyborem „Wyślij odpowiedź”
albo notatka; panel boczny z metadanymi i przypisaniem. Czas pracy zgłoszenia dochodzi w etapie 4. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\Ticket::class)
@php($canManage = auth($zone)->user()?->can(\Simplysmart\Board\Enums\BoardPermission::TicketsManage->value) === true)

@section('title', $ticket->name)
@section('lead')<span class="bd-mono">{{ $ticket->reference() }}</span> · {{ $ticket->client?->displayName() ?? text('board::tickets.none') }}@endsection

@section('page-actions')
    <x-board::status-badge :status="$ticket->priority" />
    <x-board::sla-badge :ticket="$ticket" />
    <x-board::status-badge :status="$ticket->status" />
    @if ($canManage)
        <form method="POST" action="{{ route($zone . ($ticket->isResolved() ? '.tickets.reopen' : '.tickets.resolve'), $ticket->token) }}">
            @csrf
            @method('PATCH')
            @if ($ticket->isResolved())
                <button class="bd-btn" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Undo" />{{ text('board::tickets.reopen') }}</button>
            @else
                <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Check" />{{ text('board::tickets.resolve') }}</button>
            @endif
        </form>
    @endif
@endsection

@section('content')
    <div class="bd-split">
        <section class="bd-card" aria-labelledby="ticket-thread">
            <h2 class="bd-card__title" id="ticket-thread">{{ text('board::tickets.thread.title') }}</h2>
            <ol class="bd-thread">
                @forelse ($ticket->messages->sortBy('id') as $message)
                    <li @class(['bd-message-item', 'bd-message-item--' . $message->direction->value])>
                        <div class="bd-message-item__meta">
                            <span class="bd-message-item__author">{{ $message->author?->displayName() ?? $message->sender_email ?? text('board::tickets.none') }}</span>
                            <span class="bd-badge bd-badge--{{ $message->direction === \Simplysmart\Board\Enums\MessageDirection::Note ? 'warning' : 'neutral' }}">{{ $message->direction->label() }}</span>
                            @if ($message->direction === \Simplysmart\Board\Enums\MessageDirection::Outgoing && $message->sent_at === null)
                                <span class="bd-badge bd-badge--danger">{{ text('board::tickets.thread.not_sent_badge') }}</span>
                            @endif
                            <span class="bd-table__meta">{{ $message->created_at === null ? '' : local_date($message->created_at, 'LLL') }}</span>
                        </div>
                        <p class="bd-text">{{ $message->body }}</p>
                    </li>
                @empty
                    <li class="bd-empty">{{ text('board::tickets.thread.empty') }}</li>
                @endforelse
            </ol>

            @if ($canManage)
                <form class="bd-form" method="POST" action="{{ route($zone . '.tickets.messages.store', $ticket->token) }}">
                    @csrf
                    <x-board::textarea id="reply-body" name="body" :label="text('board::tickets.thread.reply')" rows="5" required maxlength="{{ \Simplysmart\Board\Models\TicketMessage::BODY_MAX_LENGTH }}" />
                    <div class="bd-action-bar">
                        <button class="bd-btn" type="submit" name="direction" value="note"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Edit" />{{ text('board::tickets.thread.note') }}</button>
                        <button class="bd-btn bd-btn--primary" type="submit" name="direction" value="outgoing"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Send" />{{ text('board::tickets.thread.send') }}</button>
                    </div>
                </form>
            @endif
        </section>

        <aside class="bd-card" aria-labelledby="ticket-details">
            <h2 class="bd-card__title" id="ticket-details">{{ text('board::tickets.details') }}</h2>
            <dl class="bd-details">
                <dt>{{ text_data($model, 'project_id') }}</dt>
                <dd>
                    @if ($ticket->project !== null)
                        <a class="bd-link" href="{{ route($zone . '.projects.show', $ticket->project->token) }}">{{ $ticket->project->code }} · {{ $ticket->project->name }}</a>
                    @else
                        {{ text('board::tickets.none') }}
                    @endif
                </dd>
                <dt>{{ text_data($model, 'queue_id') }}</dt><dd>{{ $ticket->queue?->name ?? text('board::tickets.none') }}</dd>
                <dt>{{ text_data($model, 'requester_email') }}</dt><dd>{{ $ticket->requester_email ?? text('board::tickets.none') }}</dd>
                <dt>{{ text_data($model, 'sla_due_at') }}</dt><dd>{{ $ticket->sla_due_at === null ? text('board::tickets.sla.none') : local_date($ticket->sla_due_at, 'LLL') }}</dd>
                <dt>{{ text_data($model, 'first_response_at') }}</dt><dd>{{ $ticket->first_response_at === null ? text('board::tickets.none') : local_date($ticket->first_response_at, 'LLL') }}</dd>
                <dt>{{ text_data($model, 'resolved_at') }}</dt><dd>{{ $ticket->resolved_at === null ? text('board::tickets.none') : local_date($ticket->resolved_at, 'LLL') }}</dd>
                <dt>{{ text_data($model, 'created_at') }}</dt><dd>{{ $ticket->created_at === null ? '' : local_date($ticket->created_at, 'LLL') }}</dd>
            </dl>

            @if ($canManage)
                <form class="bd-inline-form" method="POST" action="{{ route($zone . '.tickets.assign', $ticket->token) }}">
                    @csrf
                    @method('PATCH')
                    <x-board::select id="assignee_id" name="assignee_id" :label="text_data($model, 'assignee_id')" :options="$team->mapWithKeys(static fn ($account): array => [$account->getKey() => $account->displayName()])->all()" :selected="$ticket->assignee_id" :placeholder="text('board::tickets.unassigned')" />
                    <button class="bd-btn" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Person" />{{ text('board::tickets.assign') }}</button>
                </form>
            @else
                <p class="bd-person">
                    @if ($ticket->assignee !== null)
                        <x-board::avatar :account="$ticket->assignee" small />{{ $ticket->assignee->displayName() }}
                    @else
                        {{ text('board::tickets.unassigned') }}
                    @endif
                </p>
            @endif
        </aside>
    </div>
@endsection
