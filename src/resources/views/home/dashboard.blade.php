{{-- Pulpit strefy `board`: wstęp i kafelek każdej sekcji, którą konto może otworzyć (Navigation\BoardNavigation; te same
grupy dostaje layout przez `$navigation`). Liczniki i listy pulpitu dochodzą w etapach 2–4. --}}
@extends('board::layouts.app')
@inject('boardNavigation', \Simplysmart\Board\Navigation\BoardNavigation::class)
@php($navigation = $boardNavigation->groups(request()))
@php($tiles = array_filter(array_merge(...array_values($navigation)), static fn ($tile): bool => ! $tile->current))

@section('title', text('board::layout.sections.dashboard.label'))
@section('lead', text('board::layout.dashboard.lead'))

@section('content')
    @if ($tiles !== [])
        <ul class="bd-tiles">
            @foreach ($tiles as $tile)
                <li>
                    <a class="bd-tile" href="{{ $tile->url }}">
                        <x-board::icon :icon="$tile->item->icon" />
                        <span class="bd-tile__title">{{ $tile->item->label }}</span>
                        <span class="bd-tile__text">{{ $tile->item->description }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
