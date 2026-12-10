{{-- Sejf haseł (C6): wpisy widoczne dla konta pogrupowane po projekcie i kliencie — nazwa, rodzaj, login, sekret
zamaskowany z podglądem po PIN-ie (modal D3) i kopiowaniem, przejście do szczegółów. Podglądu haseł nie ma poza tym
ekranem i szczegółami wpisu. --}}
@extends('board::layouts.app')
@php($zone = \Simplysmart\Board\Providers\BoardServiceProvider::ZONE)
@php($model = 'board::' . \Simplysmart\Board\Models\VaultEntry::class)
@php($hideAfter = \Simplysmart\Board\Http\Controllers\VaultController::HIDE_AFTER_SECONDS)

@section('title', text('board::vault.title'))
@section('lead', text('board::vault.lead'))

@section('page-actions')
    @if (auth($zone)->user()?->can(\Simplysmart\Board\Enums\BoardPermission::VaultManage->value))
        <a class="bd-btn bd-btn--primary" href="{{ route($zone . '.vault.create') }}"><x-board::icon :icon="\Simplysmart\Board\Enums\Icon::Add" />{{ text('board::vault.new') }}</a>
    @endif
@endsection

@section('content')
    @unless ($hasKey)
        <p class="bd-message bd-message--danger" role="alert">{{ text('board::vault.no_key') }}</p>
    @endunless

    @forelse ($groups as $entries)
        @php($project = $entries->first()?->project)
        <section class="bd-card bd-card--flush" aria-label="{{ $project?->name }}">
            <div class="bd-card__header">
                <h2 class="bd-card__title">{{ $project?->name }} <span class="bd-table__meta bd-mono">{{ $project?->code }} · {{ $project?->client?->displayName() ?? text('board::projects.no_client') }}</span></h2>
                <span class="bd-badge">{{ text('board::vault.count', ['count' => $entries->count()]) }}</span>
            </div>
            <div class="bd-table-wrap">
                <table class="bd-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ text_data($model, 'name') }}</th>
                            <th scope="col">{{ text_data($model, 'kind') }}</th>
                            <th scope="col">{{ text_data($model, 'login') }}</th>
                            <th scope="col">{{ text_data($model, 'secret') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($entries as $entry)
                            <tr>
                                <td><a class="bd-table__primary" href="{{ route($zone . '.vault.show', $entry->token) }}">{{ $entry->name }}</a></td>
                                <td><span class="bd-badge">{{ $entry->kind->label() }}</span></td>
                                <td class="bd-mono">{{ $entry->login ?? text('board::projects.none') }}</td>
                                <td>@include('board::vault._secret', ['entry' => $entry, 'revealed' => null])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <p class="bd-card bd-empty">{{ text('board::vault.empty') }}</p>
    @endforelse

    @include('board::vault._pin-dialog')
@endsection
