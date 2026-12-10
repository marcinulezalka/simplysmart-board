{{-- Zgłoszenie z formularza dopasowania (Mail\LandingMatchMail): wynik oceny, pola tekstowe i wybory z etykietami
(lang `board::landing.match.*`), opis zabezpieczania danych. --}}
@use('Simplysmart\Board\Landing\MatchForm')
{{ text('board::landing.match.mail_intro') }}

{{ text('board::landing.match.results.' . $result->verdict . '.badge') }}
@if ($result->budget !== null)
{{ text('board::landing.match.mail_package', ['budget' => local_money($result->budget), 'hours' => $result->hours, 'rate' => local_money((float) $result->rate)]) }}
@endif
@if ($result->priorities !== [])
{{ text('board::landing.match.priorities.label') }}: {{ implode(', ', array_map(static fn(string $priority): string => text('board::landing.match.priorities.' . $priority), $result->priorities)) }}
@endif

@foreach (array_keys(MatchForm::TEXT_FIELDS) as $field)
{{ text('board::landing.match.fields.' . $field) }}: {{ $answer($field) }}
@endforeach
{{ text('board::landing.match.fields.users') }}: {{ (int) $answer(MatchForm::USERS) >= MatchForm::USERS_MAX ? text('board::landing.match.users_max') : text('board::landing.match.users_value', ['count' => $answer(MatchForm::USERS)]) }}
@foreach (MatchForm::CHOICES as $field => $options)
{{ text('board::landing.match.fields.' . $field) }}: {{ text('board::landing.match.options.' . $field . '.' . $answer($field)) }}
@endforeach
{{ text('board::landing.match.fields.budget') }}: {{ $answer(MatchForm::BUDGET) === MatchForm::BUDGET_BELOW ? text('board::landing.match.budget_below_mail') : local_money((int) $answer(MatchForm::BUDGET)) }}
{{ text('board::landing.match.fields.data_protection') }}: {{ $answer(MatchForm::DATA_PROTECTION) }}
