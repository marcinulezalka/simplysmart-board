<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/board.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Simplysmart\Board\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Simplysmart\Board\Enums\VaultAction;
use Simplysmart\Board\Enums\VaultEntryKind;
use Simplysmart\Board\Http\Requests\VaultEntryRequest;
use Simplysmart\Board\Models\VaultAccess;
use Simplysmart\Board\Models\VaultEntry;
use Simplysmart\Board\Queries\ProjectList;
use Simplysmart\Board\Queries\TeamAccounts;
use Simplysmart\Board\Support\BoardContext;
use Simplysmart\Board\Vault\SaveVaultEntry;
use Simplysmart\Board\Vault\VaultAccessPolicy;
use Simplysmart\Board\Vault\VaultCipher;
use Simplysmart\Board\Vault\VaultLinks;
use Simplysmart\Board\Vault\VaultLog;
use Simplysmart\Board\Vault\VaultReveal;
use Simplysmart\Polygon\Auth\SignIn\PinCheckResult;
use Simplysmart\Polygon\Http\StatusMessage;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Sejf haseł (C6, C7, D3): wpisy widoczne dla konta pogrupowane po projekcie, szczegóły z dostępami i dziennikiem,
 * odsłonięcie po PIN-ie (JSON dla modalu, bez JS — strona szczegółów z sekretem w odpowiedzi, nigdy w sesji), zapis
 * kopiowania, link czasowy (token pokazany raz) i formularz wpisu. Wpis spoza widocznych — 404, zmiana bez prawa — 403.
 */
final readonly class VaultController
{
    /** Ile sekund odsłonięty sekret zostaje na ekranie. */
    public const int HIDE_AFTER_SECONDS = 30;

    /** Wierszy dziennika na stronie wpisu. */
    public const int LOG_ROWS = 50;

    public function __construct(
        private BoardContext $context,
        private VaultAccessPolicy $policy,
        private ProjectList $projects,
        private TeamAccounts $team,
    ) {}

    public function index(VaultCipher $cipher): View
    {
        $query = $this->policy->visible($this->context->organization(), $this->context->account());
        $query->with('project.client')->orderBy('project_id')->orderBy('name');

        return view('board::vault.index', ['groups' => $query->get()->groupBy('project_id'), 'hasKey' => $cipher->hasKey()]);
    }

    public function create(): View
    {
        return $this->form(new VaultEntry());
    }

    public function store(VaultEntryRequest $request, SaveVaultEntry $save): RedirectResponse
    {
        $entry = $save->save($this->context->organization(), $this->context->account(), $request->toEntryData());

        return redirect()->route($this->context->route('vault.show'), $entry->token)->with(StatusMessage::KEY, text('board::vault.saved'));
    }

    public function show(string $entry, ?string $revealed = null, ?string $linkUrl = null): View
    {
        $model = $this->find($entry);
        $model->load(['project.client', 'grants.account']);
        $log = VaultAccess::query();
        $log->where(VaultEntry::FOREIGN_KEY, $model->id)->with('account')->orderByDesc('id')->limit(self::LOG_ROWS);

        return view('board::vault.show', [
            'entry' => $model,
            'canEdit' => $this->policy->canEdit($this->context->account(), $model),
            'log' => $log->get(),
            'revealed' => $revealed,
            'linkUrl' => $linkUrl,
            'hideAfter' => self::HIDE_AFTER_SECONDS,
        ]);
    }

    public function edit(string $entry): View
    {
        return $this->form($this->editable($entry));
    }

    public function update(VaultEntryRequest $request, string $entry, SaveVaultEntry $save): RedirectResponse
    {
        $model = $save->save($this->context->organization(), $this->context->account(), $request->toEntryData(), $this->editable($entry));

        return redirect()->route($this->context->route('vault.show'), $model->token)->with(StatusMessage::KEY, text('board::vault.saved'));
    }

    public function reveal(Request $request, string $entry, VaultReveal $reveal): JsonResponse|View
    {
        $request->validate(['pin' => ['required', 'string', 'max:20']]);
        $model = $this->find($entry);
        [$result, $secret] = $reveal->reveal($model, $this->context->account(), $request->string('pin')->value(), $request->ip());

        if (! $request->expectsJson()) {
            if ($secret === null) {
                throw ValidationException::withMessages(['pin' => $this->pinMessage($result)]);
            }

            return $this->show($entry, revealed: $secret);
        }

        return $secret === null
            ? new JsonResponse(['message' => $this->pinMessage($result), 'locked' => $result === PinCheckResult::Locked], $result === PinCheckResult::Locked ? Response::HTTP_LOCKED : Response::HTTP_UNPROCESSABLE_ENTITY)
            : new JsonResponse(['secret' => $secret, 'hide_after' => self::HIDE_AFTER_SECONDS, 'message' => text('board::vault.revealed', ['name' => $model->name])], headers: ['Cache-Control' => 'no-store']);
    }

    public function copied(string $entry, VaultLog $log): JsonResponse
    {
        $log->record($this->find($entry), VaultAction::Copy, $this->context->account());

        return new JsonResponse(['message' => text('board::vault.copied')]);
    }

    public function link(Request $request, string $entry, VaultLinks $links): View
    {
        $request->validate(['hours' => ['required', 'integer', 'min:1', 'max:' . VaultLinks::MAX_HOURS]]);
        $token = $links->create($this->find($entry), $this->context->account(), $request->integer('hours'));

        return $this->show($entry, linkUrl: route($this->context->route('vault.link'), $token));
    }

    private function pinMessage(PinCheckResult $result): string
    {
        return text($result === PinCheckResult::Locked ? 'board::vault.pin.locked' : 'board::vault.pin.invalid');
    }

    private function form(VaultEntry $entry): View
    {
        $organization = $this->context->organization();
        $entry->loadMissing(['project', 'grants']);

        return view('board::vault.form', [
            'entry' => $entry,
            'projects' => $this->projects->in($organization),
            'team' => $this->team->of($organization),
            'kinds' => VaultEntryKind::cases(),
        ]);
    }

    /**
     * Wpis widoczny dla konta; inaczej 404 (nie zdradza, że wpis istnieje).
     */
    private function find(string $token): VaultEntry
    {
        $query = $this->policy->visible($this->context->organization(), $this->context->account());
        $query->where('token', $token);

        return $query->first() ?? throw new NotFoundHttpException();
    }

    private function editable(string $token): VaultEntry
    {
        $entry = $this->find($token);

        return $this->policy->canEdit($this->context->account(), $entry) ? $entry : throw new AccessDeniedHttpException();
    }
}
