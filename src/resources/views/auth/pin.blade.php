@extends('board::layouts.sign-in')

@section('title', $zone->signInText('pin_title'))
@section('error-fields', 'pin')

@section('panel')
    <form class="bd-sign-in__form" method="POST" action="{{ route($zone->routeName('auth.pin.store')) }}">
        @csrf
        <x-board::field id="pin" name="pin" type="password" inputmode="numeric" pattern="[0-9]*" :label="$zone->signInText('pin')" autocomplete="current-password" maxlength="{{ $pinLength->max }}" required autofocus />
        <button class="bd-btn bd-btn--primary bd-btn--large bd-btn--block" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::SignIn" />{{ $zone->signInText('pin_submit') }}</button>
    </form>
    <div class="bd-sign-in__links">
        <a class="bd-link" href="{{ route($zone->routeName('auth.forgot-pin')) }}">{{ $zone->signInText('forgot_pin_link') }}</a>
    </div>
@endsection
