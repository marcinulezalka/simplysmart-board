@extends('board::layouts.sign-in')

@section('title', text('account.screen_lock.title'))
@section('error-fields', 'pin')

@section('panel')
    <form class="bd-sign-in__form" method="POST" action="{{ route($zone->routeName('account.unlock.store')) }}">
        @csrf
        <x-board::field id="pin" name="pin" type="password" inputmode="numeric" pattern="[0-9]*" :label="text('account.screen_lock.pin')" autocomplete="current-password" maxlength="{{ $pinLength->max }}" required autofocus />
        <button class="bd-btn bd-btn--primary bd-btn--large bd-btn--block" type="submit">{{ text('account.screen_lock.submit') }}</button>
    </form>
    <form class="bd-sign-in__links" method="POST" action="{{ route($zone->routeName('auth.logout')) }}">
        @csrf
        <button class="bd-link" type="submit">{{ text('account.screen_lock.sign_out') }}</button>
    </form>
@endsection
