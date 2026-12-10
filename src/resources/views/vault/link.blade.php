{{-- Link czasowy sejfu bez logowania: przy pierwszym otwarciu w terminie — nazwa wpisu, login i sekret; potem „link
wygasł”. Zmienne: $entry, $secret (null — wygasły albo użyty). --}}
@extends('board::layouts.sign-in')

@section('title', $secret === null ? text('board::vault.link.expired_title') : $entry->name)

@section('panel')
    @if ($secret === null)
        <p class="bd-message bd-message--danger" role="alert">{{ text('board::vault.link.expired') }}</p>
    @else
        <dl class="bd-details">
            <dt>{{ text_data('board::' . \Simplysmart\Board\Models\VaultEntry::class, 'login') }}</dt><dd class="bd-mono">{{ $entry->login ?? text('board::projects.none') }}</dd>
            <dt>{{ text_data('board::' . \Simplysmart\Board\Models\VaultEntry::class, 'secret') }}</dt><dd class="bd-mono">{{ $secret }}</dd>
        </dl>
        <p class="bd-hint">{{ text('board::vault.link.once') }}</p>
    @endif
@endsection
