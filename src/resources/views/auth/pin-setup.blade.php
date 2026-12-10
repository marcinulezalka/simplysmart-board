@extends('board::layouts.sign-in')

@section('title', $zone->signInText('pin_setup_title'))
@section('intro', $zone->signInText('pin_setup_intro', ['min' => $pinLength->min, 'max' => $pinLength->max]))
@section('error-fields', 'pin,pin_confirmation')

@section('panel')
    <form class="bd-sign-in__form" method="POST" action="{{ route($zone->routeName('auth.pin-setup.store')) }}">
        @csrf
        <x-board::field id="pin" name="pin" type="password" inputmode="numeric" pattern="[0-9]*" :label="$zone->signInText('pin')" autocomplete="new-password" maxlength="{{ $pinLength->max }}" required autofocus />
        <x-board::field id="pin_confirmation" name="pin_confirmation" type="password" inputmode="numeric" pattern="[0-9]*" :label="$zone->signInText('pin_confirmation')" autocomplete="new-password" maxlength="{{ $pinLength->max }}" required />
        <button class="bd-btn bd-btn--primary bd-btn--large bd-btn--block" type="submit">{{ $zone->signInText('pin_setup_submit') }}</button>
    </form>
@endsection
