{{-- Lista zgłoszeń (C4): filtr stanu (domyślnie otwarte, czyli nierozwiązane), tabela z terminem SLA; „Nowe zgłoszenie”
z uprawnieniem `tickets.manage`. Przycisk „Z poczty (n)” dochodzi w etapie 6. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)

@section('title', text('board::layout.sections.tickets.label'))

@section('page-actions')
    @if ($fromMail !== null)
        <a class="bd-btn" href="{{ auth($zone)->user()?->can(\Simplysmart\Board\Enums\BoardPermission::SettingsManage->value) ? route($zone . '.settings.mail.edit') : route($zone . '.tickets.index', [\Simplysmart\Board\Enums\TicketStatus::PARAMETER => 'new']) }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Mail" />{{ text('board::mail.from_mail', ['count' => $fromMail]) }}</a>
    @endif
    @if (auth($zone)->user()?->can(\Simplysmart\Board\Enums\BoardPermission::TicketsManage->value))
        <a class="bd-btn bd-btn--primary" href="{{ route($zone . '.tickets.create') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::tickets.new') }}</a>
    @endif
@endsection

@section('content')
    <nav class="bd-tabs" aria-label="{{ text('board::tickets.filters') }}">
        <a class="bd-tab" href="{{ route($zone . '.tickets.index') }}" @if ($status === null) aria-current="page" @endif>{{ text('board::tickets.unresolved') }}</a>
        @foreach (\Simplysmart\Board\Enums\TicketStatus::cases() as $option)
            <a class="bd-tab" href="{{ route($zone . '.tickets.index', [\Simplysmart\Board\Enums\TicketStatus::PARAMETER => $option->value]) }}" @if ($status === $option) aria-current="page" @endif>{{ $option->label() }}</a>
        @endforeach
    </nav>

    @if ($tickets->isEmpty())
        <p class="bd-card bd-empty">{{ text('board::tickets.empty') }}</p>
    @else
        @include('board::tickets._table', ['tickets' => $tickets])
    @endif
@endsection
