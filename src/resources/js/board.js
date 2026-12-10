/**
 * This file is part of simplysmart/board.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

import { initFloatingPanel } from '../../../../polygon/src/resources/js/floating-panel.js';

/**
 * Zachowanie strefy board: pływający panel czasu (mechanizm polygonu), licznik hh:mm:ss liczony od chwili startu
 * z serwera ([data-bd-timer]), start i stop licznika JSON-em z błędem przy formularzu i odświeżeniem widoku po sukcesie,
 * wyszukiwarka projektów panelu i dwustopniowe potwierdzenie usunięcia ([data-bd-confirm]: pierwsze kliknięcie zmienia
 * przycisk na „Potwierdź”, drugie wysyła, po 5 s wraca kosz), modal PIN-u sejfu z odsłonięciem JSON-em, ukryciem po
 * czasie z serwera i kopiowaniem z zapisem w dzienniku. Bez JS wszystko działa zwykłymi formularzami.
 */
initFloatingPanel();

const CONFIRM_TIMEOUT = 5000;

const pad = (value) => String(value).padStart(2, '0');

function tickTimers() {
    document.querySelectorAll('[data-bd-timer]').forEach((timer) => {
        const seconds = Math.max(0, Math.floor((Date.now() - Date.parse(timer.dataset.bdTimer)) / 1000));
        timer.textContent = `${pad(Math.floor(seconds / 3600))}:${pad(Math.floor((seconds % 3600) / 60))}:${pad(seconds % 60)}`;
    });
}

function errorFor(form) {
    return form.querySelector('[data-bd-time-error]') ?? form.closest('[data-bd-time-panel], [data-bd-time-day]')?.querySelector('[data-bd-time-error]');
}

async function submitJson(form) {
    const panelTitle = form.closest('[data-bd-time-panel]')?.querySelector('[data-bd-panel-title]');
    const titleTarget = form.querySelector('[data-bd-panel-title-target]');
    if (panelTitle && titleTarget) {
        titleTarget.value = panelTitle.value;
    }

    const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
    });

    if (response.ok) {
        window.location.reload();
        return;
    }

    const payload = await response.json().catch(() => ({}));
    const message = Object.values(payload.errors ?? {}).flat()[0] ?? payload.message ?? '';
    const error = errorFor(form);
    if (error) {
        error.textContent = message;
    }
}

document.querySelectorAll('[data-bd-time-start], [data-bd-time-action]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        submitJson(form);
    });
});

document.querySelectorAll('[data-bd-panel-search]').forEach((search) => {
    const list = search.closest('[data-bd-time-panel]')?.querySelector('[data-bd-panel-projects]');
    search.addEventListener('input', () => {
        const query = search.value.trim().toLowerCase();
        let visible = 0;
        list?.querySelectorAll('[data-bd-panel-project]').forEach((item) => {
            item.hidden = query !== '' && !item.dataset.bdPanelProject.includes(query);
            visible += item.hidden ? 0 : 1;
        });
        const empty = list?.querySelector('[data-bd-panel-empty]');
        if (empty) {
            empty.hidden = visible > 0;
        }
    });
});

document.querySelectorAll('[data-bd-confirm]').forEach((form) => {
    const button = form.querySelector('.bd-confirm');
    if (!button) {
        return;
    }
    const original = button.innerHTML;
    let timeout = null;

    form.addEventListener('submit', (event) => {
        if (button.classList.contains('is-confirming')) {
            return;
        }
        event.preventDefault();
        button.classList.add('is-confirming');
        button.textContent = button.dataset.bdConfirmLabel;
        timeout = window.setTimeout(() => {
            button.classList.remove('is-confirming');
            button.innerHTML = original;
        }, CONFIRM_TIMEOUT);
    });
    form.addEventListener('reset', () => window.clearTimeout(timeout));
});

const csrf = () => document.querySelector('input[name="_token"]')?.value ?? '';

function maskSecret(root) {
    const value = root.querySelector('[data-bd-secret]');
    value.textContent = '••••••••••';
    delete value.dataset.bdRevealed;
    delete root.dataset.bdValue;
    root.querySelector('[data-bd-reveal-button]').hidden = false;
    root.querySelector('[data-bd-copy-button]').hidden = true;
}

function showSecret(root, secret) {
    const value = root.querySelector('[data-bd-secret]');
    value.textContent = secret;
    root.dataset.bdValue = secret;
    root.querySelector('[data-bd-reveal-button]').hidden = true;
    root.querySelector('[data-bd-copy-button]').hidden = false;
    window.setTimeout(() => maskSecret(root), Number(root.dataset.bdHideAfter || 30) * 1000);
}

const pinDialog = document.querySelector('[data-bd-pin-dialog]');
let pinTarget = null;

document.querySelectorAll('[data-bd-secret-root]').forEach((root) => {
    const value = root.querySelector('[data-bd-secret]');
    if (value.dataset.bdRevealed !== undefined) {
        showSecret(root, value.textContent);
    }
    root.querySelector('[data-bd-reveal-button]').addEventListener('click', () => {
        if (!pinDialog) {
            return;
        }
        pinTarget = root;
        pinDialog.querySelector('[data-bd-pin-subject]').textContent = root.dataset.bdSubject;
        pinDialog.querySelector('[data-bd-pin-error]').textContent = '';
        pinDialog.querySelector('input[name="pin"]').value = '';
        pinDialog.showModal();
    });
    root.querySelector('[data-bd-copy-button]').addEventListener('click', async () => {
        if (!root.dataset.bdValue) {
            return;
        }
        await navigator.clipboard.writeText(root.dataset.bdValue);
        fetch(root.dataset.bdCopied, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf() }, credentials: 'same-origin' });
    });
});

pinDialog?.querySelector('[data-bd-pin-cancel]').addEventListener('click', () => pinDialog.close());
pinDialog?.querySelector('[data-bd-pin-form]').addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!pinTarget) {
        return;
    }
    const pin = pinDialog.querySelector('input[name="pin"]');
    const response = await fetch(pinTarget.dataset.bdReveal, {
        method: 'POST',
        body: new URLSearchParams({ pin: pin.value }),
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
        credentials: 'same-origin',
    });
    const payload = await response.json().catch(() => ({}));
    if (response.ok) {
        pinDialog.close();
        showSecret(pinTarget, payload.secret);
        return;
    }
    pin.value = '';
    pin.focus();
    pinDialog.querySelector('[data-bd-pin-error]').textContent = payload.message ?? Object.values(payload.errors ?? {}).flat()[0] ?? '';
});

tickTimers();
window.setInterval(tickTimers, 1000);
