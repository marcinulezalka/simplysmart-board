@extends('board::layouts.sign-in')

@section('title', $zone->signInText('title'))
@section('intro', text('board::auth.login_intro.' . $zone->name))
@section('error-fields', 'email')

@section('panel')
    <form class="bd-sign-in__form" method="POST" action="{{ route($zone->routeName('auth.login.store')) }}">
        @csrf
        <x-polygon::honeypot />
        <x-board::field id="email" name="email" type="email" :label="$zone->signInText('email')" :value="old('email')" autocomplete="username" required autofocus />
        <button class="bd-btn bd-btn--primary bd-btn--large bd-btn--block" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Mail" />{{ $zone->signInText('submit') }}</button>
    </form>
@endsection
