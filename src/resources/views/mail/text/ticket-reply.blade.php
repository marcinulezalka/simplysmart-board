{{ $ticket->reference() }} · {{ $ticket->name }}

{{ $reply->body }}

@if ($reply->author !== null)
{{ $reply->author->displayName() }}

@endif
{{ text('board::tickets.mail.footer') }}
