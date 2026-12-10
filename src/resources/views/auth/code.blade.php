@extends('board::layouts.sign-in')

@section('title', $zone->signInText('code_title'))
@section('intro', $zone->signInText('code_intro', ['email' => $email, 'length' => $codeLength, 'minutes' => $validForMinutes]))
@section('error-fields', 'code')

@section('panel')
    <form class="bd-sign-in__form" method="POST" action="{{ route($zone->routeName('auth.code.store')) }}">
        @csrf
        <x-board::field class="bd-input--code" id="code" name="code" :label="$zone->signInText('code')" inputmode="numeric" autocomplete="one-time-code" maxlength="{{ $codeLength }}" pattern="[0-9]*" required autofocus />
        @if ($rememberDeviceDays !== null)
            <label class="bd-check">
                <input type="checkbox" id="remember_device" name="remember_device" value="1" @checked(old('remember_device'))>
                {{ $zone->signInText('remember_device', ['days' => $rememberDeviceDays]) }}
            </label>
        @endif
        <button class="bd-btn bd-btn--primary bd-btn--large bd-btn--block" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::SignIn" />{{ $zone->signInText('continue') }}</button>
    </form>
    <div class="bd-sign-in__links">
        <a class="bd-link" href="{{ route($zone->routeName('auth.login')) }}">{{ $zone->signInText('change_email') }}</a>
        <form method="POST" action="{{ route($zone->routeName('auth.code.resend')) }}">
            @csrf
            <button class="bd-link" type="submit" @disabled($resendIn > 0)>{{ $zone->signInText('resend') }}</button>
        </form>
    </div>
@endsection
