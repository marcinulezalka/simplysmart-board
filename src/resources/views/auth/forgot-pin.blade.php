@extends('board::layouts.sign-in')

@section('title', $zone->signInText('forgot_pin.title'))
@section('error-fields', $codePending ? 'code' : 'email')

@section('panel')
    @if ($codePending)
        <form class="bd-sign-in__form" method="POST" action="{{ route($zone->routeName('auth.forgot-pin.reset')) }}">
            @csrf
            <x-board::field class="bd-input--code" id="code" name="code" :label="$zone->signInText('code')" inputmode="numeric" autocomplete="one-time-code" maxlength="{{ $codeLength }}" pattern="[0-9]*" required autofocus />
            <button class="bd-btn bd-btn--primary bd-btn--large bd-btn--block" type="submit">{{ $zone->signInText('forgot_pin.recovery.reset') }}</button>
        </form>
    @else
        <form class="bd-sign-in__form" method="POST" action="{{ route($zone->routeName('auth.forgot-pin.code')) }}">
            @csrf
            <x-board::field id="email" name="email" type="email" :label="$zone->signInText('forgot_pin.recovery.email')" :value="old('email')" autocomplete="username" required autofocus />
            <button class="bd-btn bd-btn--primary bd-btn--large bd-btn--block" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Send" />{{ $zone->signInText('forgot_pin.recovery.send') }}</button>
        </form>
    @endif
    <div class="bd-sign-in__links">
        <a class="bd-link" href="{{ route($zone->routeName('auth.login')) }}">{{ $zone->signInText('forgot_pin.back') }}</a>
        @if ($codePending)
            <form method="POST" action="{{ route($zone->routeName('auth.forgot-pin.cancel')) }}">
                @csrf
                @method('DELETE')
                <button class="bd-link" type="submit">{{ $zone->signInText('forgot_pin.recovery.other_address') }}</button>
            </form>
        @endif
    </div>
@endsection
