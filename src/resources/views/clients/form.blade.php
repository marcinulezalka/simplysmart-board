{{-- Nowy klient (kontrahent polygonu) z opcjonalną osobą kontaktową (kontakt główny). --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)

@section('title', text('board::clients.new'))

@section('content')
    <form class="bd-card bd-form" method="POST" action="{{ route($zone . '.clients.store') }}">
        @csrf
        <div class="bd-form__grid">
            <x-board::field wide id="name" name="name" :label="text('board::clients.name')" :value="old('name')" required maxlength="255" />
            <x-board::field id="nip" name="nip" inputmode="numeric" :label="text('board::clients.nip')" :value="old('nip')" maxlength="20" />
            <x-board::field id="city" name="city" :label="text('board::clients.city')" :value="old('city')" maxlength="100" />
            <x-board::field id="email" name="email" type="email" :label="text('board::clients.email')" :value="old('email')" maxlength="255" />
            <x-board::field id="phone" name="phone" type="tel" :label="text('board::clients.phone')" :value="old('phone')" maxlength="40" />
            <fieldset class="bd-fieldset bd-form__wide">
                <legend class="bd-label">{{ text('board::clients.contact_person') }}</legend>
                <div class="bd-form__grid">
                    <x-board::field id="contact_name" name="contact_name" :label="text('board::clients.contact_name')" :value="old('contact_name')" maxlength="255" />
                    <x-board::field id="contact_email" name="contact_email" type="email" :label="text('board::clients.contact_email')" :value="old('contact_email')" maxlength="255" />
                    <x-board::field id="contact_phone" name="contact_phone" type="tel" :label="text('board::clients.contact_phone')" :value="old('contact_phone')" maxlength="40" />
                </div>
            </fieldset>
            <x-board::textarea wide id="notes" name="notes" :label="text('board::clients.notes')" :value="old('notes')" />
        </div>
        <div class="bd-action-bar">
            <a class="bd-btn bd-btn--subtle" href="{{ route($zone . '.clients.index') }}">{{ text('board::projects.cancel') }}</a>
            <button class="bd-btn bd-btn--primary" type="submit"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::clients.save') }}</button>
        </div>
    </form>
@endsection
