{{-- Odpowiedź zespołu na zgłoszenie (Mail\TicketReplyMail) w layoucie maili polygonu: numer i temat, treść odpowiedzi,
podpis autora i prośba o odpowiedź w tym wątku. --}}
@extends('polygon::mail.layout')

@section('content')
    <p style="margin:0 0 16px;font-size:13px;color:#6b7280;">{{ $ticket->reference() }} · {{ $ticket->name }}</p>
    <div style="margin:0 0 16px;white-space:pre-line;">{{ $reply->body }}</div>
    @if ($reply->author !== null)
        <p style="margin:0 0 16px;">{{ $reply->author->displayName() }}</p>
    @endif
    <p style="margin:0;font-size:13px;color:#6b7280;">{{ text('board::tickets.mail.footer') }}</p>
@endsection
