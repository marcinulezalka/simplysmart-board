{{-- Portal klienta: zgłoszenie — stan, projekt, wątek bez notatek wewnętrznych (odpowiedzi zespołu i wiadomości
klienta) i pole odpowiedzi. --}}
@extends('board::layouts.portal')
@php($zone = \Simplysmart\Board\Providers\ClientPortalServiceProvider::ZONE)

@section('title', $ticket->name)
@section('lead')<span class="bd-mono">{{ $ticket->reference() }}</span> · {{ $ticket->project?->name ?? text('board::tickets.none') }}@endsection

@section('page-actions')
    <x-board::status-badge :status="$ticket->status" />
@endsection

@section('content')
    <section class="bd-card" aria-labelledby="ticket-thread">
        <h2 class="bd-card__title" id="ticket-thread">{{ text('board::tickets.thread.title') }}</h2>
        <ol class="bd-thread">
            @foreach ($ticket->messages as $message)
                <li @class(['bd-message-item', 'bd-message-item--' . $message->direction->value])>
                    <div class="bd-message-item__meta">
                        <span class="bd-message-item__author">{{ $message->direction === \Simplysmart\Board\Enums\MessageDirection::Outgoing ? config('app.name') : ($message->sender_email ?? text('board::tickets.none')) }}</span>
                        <span class="bd-table__meta">{{ $message->created_at === null ? '' : local_date($message->created_at, 'LLL') }}</span>
                    </div>
                    <p class="bd-text">{{ $message->body }}</p>
                </li>
            @endforeach
        </ol>

        <form class="bd-form" method="POST" action="{{ route($zone . '.tickets.reply', $ticket->token) }}">
            @csrf
            <x-board::textarea id="reply-body" name="body" :label="text('board::portal.reply')" rows="5" required maxlength="{{ \Simplysmart\Board\Models\TicketMessage::BODY_MAX_LENGTH }}" />
            <div class="bd-action-bar">
                <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Send" />{{ text('board::portal.send_reply') }}</button>
            </div>
        </form>
    </section>
@endsection
