/**
 * This file is part of simplysmart/board.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

/**
 * Zachowanie landingu (widok board::landing): menu na wąskim ekranie, fazy kapsuły w karcie rdzenia ([data-lp-phase] —
 * wysokość wypełnienia, etykieta i stan długu), wybór etapu schematu przepływu ([data-lp-detail], także Enter i Spacja),
 * przełącznik „przed / po” sekcji długu ([data-lp-cyber]: klawisz ctrl i przyciski trybu), kalkulator RBH (tabela kroków
 * z serwera w [data-lp-steps] — tu tylko podmiana tekstów; przyciski pakietów [data-lp-package] ustawiają kwotę),
 * suwak liczby użytkowników formularza, formularz dopasowania w <dialog data-lp-match-dialog> otwieranym przyciskami
 * [data-lp-match] (sam otwiera się po powrocie z wynikiem albo błędami: data-lp-open) i zgoda na cookies polygonu.
 * Bez JS strona działa: pierwsza faza, opis pierwszego etapu, oba stany długu, kalkulator z wartością startową,
 * formularz przez :target; pasek zgody bez JS się nie pokazuje (powstają tylko cookies niezbędne).
 */
document.documentElement.classList.add('lp-js');

import { initCookieConsent } from '../../../../polygon/src/resources/js/cookie-consent.js';

const press = (buttons, active) => buttons.forEach((button) => button.setAttribute('aria-pressed', String(button === active)));

function initMenu() {
    const toggle = document.querySelector('[data-lp-menu]');
    const nav = toggle && document.getElementById(toggle.getAttribute('aria-controls'));

    if (!toggle || !nav) {
        return;
    }

    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        nav.toggleAttribute('data-open', open);
    };

    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('click', (event) => event.target.closest('a') && setOpen(false));
}

function initPhases() {
    const core = document.querySelector('[data-lp-core]');

    if (!core) {
        return;
    }

    const buttons = [...core.querySelectorAll('[data-lp-phase]')];
    const fill = core.querySelector('[data-lp-fill]');
    const cap = core.querySelector('[data-lp-cap]');
    const label = core.querySelector('[data-lp-phase-label]');
    const debt = core.querySelector('[data-lp-phase-debt-value]');

    buttons.forEach((button) => button.addEventListener('click', () => {
        const top = button.dataset.lpPhase;

        press(buttons, button);
        fill?.setAttribute('y', top);
        cap?.setAttribute('cy', top);
        label.textContent = button.dataset.lpPhaseText;
        debt.textContent = button.dataset.lpPhaseDebt;
    }));
}

function initFlow() {
    const detail = document.querySelector('[data-lp-flow-detail]');
    const nodes = [...document.querySelectorAll('[data-lp-detail]')];

    const select = (node) => {
        press(nodes, node);
        detail.textContent = node.dataset.lpDetail;
    };

    nodes.forEach((node) => {
        node.addEventListener('click', () => select(node));
        node.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                select(node);
            }
        });
    });
}

function initCyber() {
    const panel = document.querySelector('[data-lp-cyber]');

    if (!panel) {
        return;
    }

    const toggle = panel.querySelector('[data-lp-cyber-toggle]');
    const options = [...panel.querySelectorAll('[data-lp-cyber-set]')];

    const setState = (state) => {
        panel.dataset.lpCyber = state;
        toggle?.setAttribute('aria-pressed', String(state === 'after'));
        options.forEach((option) => option.setAttribute('aria-pressed', String(option.dataset.lpCyberSet === state)));
    };

    toggle?.addEventListener('click', () => setState(panel.dataset.lpCyber === 'after' ? 'before' : 'after'));
    options.forEach((option) => option.addEventListener('click', () => setState(option.dataset.lpCyberSet)));
    setState('before');
}

function initCalculator() {
    const calculator = document.querySelector('[data-lp-calculator]');

    if (!calculator) {
        return;
    }

    const steps = JSON.parse(calculator.dataset.lpSteps);
    const slider = calculator.querySelector('[data-lp-budget]');
    const outputs = [...calculator.querySelectorAll('[data-lp-out]')];

    const render = () => {
        const step = steps[slider.value];

        if (step) {
            outputs.forEach((output) => {
                output.textContent = step[output.dataset.lpOut];
            });
        }
    };

    slider.addEventListener('input', render);
    document.querySelectorAll('[data-lp-package]').forEach((button) => button.addEventListener('click', () => {
        slider.value = button.dataset.lpPackage;
        render();
        calculator.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'center' });
    }));
    render();
}

function initUsersSlider() {
    const wrapper = document.querySelector('[data-lp-users]');
    const slider = wrapper?.querySelector('input[type="range"]');
    const output = wrapper?.querySelector('output');

    if (!slider || !output) {
        return;
    }

    const render = () => {
        output.textContent = Number(slider.value) >= Number(wrapper.dataset.lpUsersMax)
            ? wrapper.dataset.lpUsersMaxLabel
            : wrapper.dataset.lpUsersLabel.replace('#', slider.value);
    };

    slider.addEventListener('input', render);
    render();
}

function initMatchDialog() {
    const dialog = document.querySelector('[data-lp-match-dialog]');

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    document.querySelectorAll('[data-lp-match]').forEach((trigger) => trigger.addEventListener('click', (event) => {
        event.preventDefault();
        dialog.showModal();
    }));
    dialog.querySelector('[data-lp-close]')?.addEventListener('click', (event) => {
        event.preventDefault();
        dialog.close();
    });
    dialog.addEventListener('click', (event) => event.target === dialog && dialog.close());
    dialog.addEventListener('close', () => {
        if (location.hash === `#${dialog.id}`) {
            history.replaceState(null, '', location.pathname + location.search);
        }
    });

    if (dialog.hasAttribute('data-lp-open') || location.hash === `#${dialog.id}`) {
        dialog.showModal();
    }
}

initMenu();
initPhases();
initFlow();
initCyber();
initCalculator();
initUsersSlider();
initMatchDialog();
initCookieConsent();
