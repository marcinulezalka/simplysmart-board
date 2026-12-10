{{-- Pulpit strefy `board` (etap 0): strona zastępcza na layoutcie logowania polygonu z wylogowaniem; w etapie 1 zastąpi
ją pulpit w motywie Fluent 2 paczki (layout z paskiem bocznym i navbarem według prototypu). --}}
@extends('polygon::layouts.sign-in')

@section('title', text('board::layout.dashboard.title'))
@section('intro', text('board::layout.dashboard.lead'))

@section('panel')
    <form method="POST" action="{{ route(\Simplysmart\Board\Providers\BoardServiceProvider::ZONE . '.auth.logout') }}">
        @csrf
        <x-polygon::sign-in.submit>{{ text('board::layout.sign_out') }}</x-polygon::sign-in.submit>
    </form>
@endsection
