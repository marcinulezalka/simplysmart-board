{{-- Awatar konta z inicjałami (Profile\AccountAvatar polygonu), nazwa w podpowiedzi i dla czytnika ekranu. Props:
$account (konto strefy), $small (24 px w listach). --}}
@props(['account', 'small' => false])
@inject('accountAvatar', \Simplysmart\Polygon\Profile\AccountAvatar::class)
<span {{ $attributes->class(['bd-avatar', 'bd-avatar--small' => $small]) }} title="{{ $account->displayName() }}"><span aria-hidden="true">{{ $accountAvatar->initials($account) }}</span><span class="bd-visually-hidden">{{ $account->displayName() }}</span></span>
