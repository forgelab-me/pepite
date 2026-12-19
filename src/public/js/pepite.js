/*
 * Pépite's shared interactions, loaded on every page of the layout after
 * Bootstrap's bundle. Markup opts in with data attributes; no inline handler
 * is needed, which also keeps a strict Content-Security-Policy possible.
 *
 *   Copy     <button data-copy="#source-id">  copies an input's value or an
 *            element's text. An optional <span data-copy-label> inside the
 *            button is swapped for "Copied". Works over plain HTTP too.
 *   Confirm  <form data-confirm="Message"> (or a submit button carrying it)
 *            asks in the layout's #confirm-modal before submitting. Options:
 *            data-confirm-title, data-confirm-button, data-confirm-variant
 *            (danger by default; warning, success or primary) and
 *            data-confirm-expect="text" to make the user type that text,
 *            which is then sent as the form's name="confirm" field.
 *   Select   <input data-autoselect> selects its content when focused.
 *   Errors   <div data-error-summary> (the alert above a form that failed
 *            validation) takes focus on load, so the news is not missed.
 */
(function () {
    'use strict';

    var RESET_AFTER_MS = 2000;

    /* ---------------------------------------------------------------- Copy */

    var liveRegion = null;

    // Sighted users get the icon swap; this is the same news for a screen
    // reader, which would otherwise hear nothing at all after pressing Copy.
    function announce(message) {
        if (!liveRegion) {
            liveRegion = document.createElement('div');
            liveRegion.className = 'visually-hidden';
            liveRegion.setAttribute('role', 'status');
            document.body.appendChild(liveRegion);
        }
        liveRegion.textContent = '';
        window.setTimeout(function () { liveRegion.textContent = message; }, 50);
    }

    // navigator.clipboard only exists in a secure context, and a self-hosted
    // Pépite is often served over plain HTTP on an intranet.
    function legacyCopy(text) {
        var previous = document.activeElement;
        var area = document.createElement('textarea');
        var ok = false;

        area.value = text;
        area.setAttribute('readonly', '');
        area.style.cssText = 'position:fixed;top:-1000px;opacity:0';
        document.body.appendChild(area);
        area.select();
        try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
        document.body.removeChild(area);
        if (previous && previous.focus) { previous.focus(); }

        return ok;
    }

    function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text).then(
                function () { return true; },
                function () { return legacyCopy(text); }
            );
        }

        return Promise.resolve(legacyCopy(text));
    }

    function showCopyState(button, state) {
        var icon = button.querySelector('.bi');
        var label = button.querySelector('[data-copy-label]');

        if (button.__copyTimer) {
            window.clearTimeout(button.__copyTimer);
        } else {
            button.__copyIdle = {
                icon: icon ? icon.className : '',
                label: label ? label.textContent : ''
            };
        }

        if (icon) { icon.className = state === 'done' ? 'bi bi-check2' : 'bi bi-x-lg'; }
        if (label) { label.textContent = state === 'done' ? 'Copied' : 'Press Ctrl+C'; }

        button.__copyTimer = window.setTimeout(function () {
            if (icon) { icon.className = button.__copyIdle.icon; }
            if (label) { label.textContent = button.__copyIdle.label; }
            button.__copyTimer = null;
        }, RESET_AFTER_MS);
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-copy]');
        if (!button) { return; }

        var source = document.querySelector(button.getAttribute('data-copy'));
        if (!source) { return; }

        var text = 'value' in source ? source.value : source.textContent.trim();

        copyText(text).then(function (ok) {
            showCopyState(button, ok ? 'done' : 'failed');
            if (ok) {
                announce('Copied to clipboard');
            } else {
                // Leave the text selected so Ctrl+C is one keystroke away.
                if (source.select) { source.select(); }
                announce('Copy failed. The text is selected: press Ctrl+C to copy it.');
            }
        });
    });

    document.addEventListener('focusin', function (event) {
        if (event.target.hasAttribute && event.target.hasAttribute('data-autoselect')) {
            event.target.select();
        }
    });

    /* -------------------------------------------------------------- Errors */

    // A form re-rendered after a failed submit looks almost unchanged; moving
    // focus to the summary tells a keyboard or screen-reader user what happened.
    // preventScroll is off on purpose: the summary sits above the fields.
    var summary = document.querySelector('[data-error-summary]');
    if (summary) { summary.focus(); }

    /* ------------------------------------------------------------- Confirm */

    var VARIANTS = ['danger', 'warning', 'success', 'primary'];
    var dialog = null;
    var closing = false;

    function dom(id) { return document.getElementById(id); }

    function ask(options) {
        var modalEl = dom('confirm-modal');
        if (!modalEl || !window.bootstrap) { return false; }

        var ok = dom('confirm-ok');
        var typed = dom('confirm-typed');
        var input = dom('confirm-input');
        var confirmed = false;

        if (!dialog) {
            dialog = window.bootstrap.Modal.getOrCreateInstance(modalEl);
            modalEl.addEventListener('hide.bs.modal', function () { closing = true; });
            modalEl.addEventListener('hidden.bs.modal', function () { closing = false; });
        }

        // Bootstrap ignores show() while the previous dialog is still fading
        // out (a double click does that); open once it is gone instead of
        // swallowing the click.
        if (closing) {
            modalEl.addEventListener('hidden.bs.modal', function () { ask(options); }, { once: true });
            return true;
        }

        dom('confirm-title').textContent = options.title;
        dom('confirm-message').textContent = options.message;
        ok.textContent = options.button;
        VARIANTS.forEach(function (variant) { ok.classList.remove('btn-' + variant); });
        ok.classList.add('btn-' + options.variant);
        ok.disabled = options.expect !== '';

        typed.hidden = options.expect === '';
        dom('confirm-expect').textContent = options.expect;
        input.value = '';

        function matches() { return options.expect === '' || input.value === options.expect; }

        function onInput() { ok.disabled = !matches(); }

        function onKey(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                if (matches()) { ok.click(); }
            }
        }

        function onOk() {
            if (!matches()) { return; }
            confirmed = true;
            ok.disabled = true;
            dialog.hide();
            options.onConfirm(input.value);
        }

        function onShown() {
            // Cancel, not the destructive button, takes focus by default: an
            // accidental Enter must not be what deletes something.
            (options.expect !== '' ? input : modalEl.querySelector('[data-bs-dismiss="modal"].btn-outline-secondary')).focus();
        }

        function onHidden() {
            input.removeEventListener('input', onInput);
            input.removeEventListener('keydown', onKey);
            ok.removeEventListener('click', onOk);
            modalEl.removeEventListener('shown.bs.modal', onShown);
            modalEl.removeEventListener('hidden.bs.modal', onHidden);
            if (!confirmed && options.opener && options.opener.focus) { options.opener.focus(); }
        }

        input.addEventListener('input', onInput);
        input.addEventListener('keydown', onKey);
        ok.addEventListener('click', onOk);
        modalEl.addEventListener('shown.bs.modal', onShown);
        modalEl.addEventListener('hidden.bs.modal', onHidden);
        dialog.show();

        return true;
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;
        var submitter = event.submitter || null;
        var source = submitter && submitter.hasAttribute('data-confirm') ? submitter : form;

        if (!source.hasAttribute || !source.hasAttribute('data-confirm') || form.__confirmed) { return; }

        var variant = source.getAttribute('data-confirm-variant') || 'danger';
        var shown = ask({
            message: source.getAttribute('data-confirm'),
            title: source.getAttribute('data-confirm-title') || 'Please confirm',
            button: source.getAttribute('data-confirm-button') || 'Confirm',
            variant: VARIANTS.indexOf(variant) === -1 ? 'danger' : variant,
            expect: source.getAttribute('data-confirm-expect') || '',
            opener: submitter || document.activeElement,
            onConfirm: function (typedText) {
                var field = form.querySelector('[name="confirm"]');
                if (field) { field.value = typedText; }

                // The flag lets this one submission through the listener
                // above; it is cleared even if validation stops it.
                form.__confirmed = true;
                try {
                    if (form.requestSubmit) { form.requestSubmit(submitter); } else { form.submit(); }
                } finally {
                    form.__confirmed = false;
                }
            }
        });

        // Without the modal (script failure) a destructive action must not
        // slip through unasked: fall back to the browser's own dialog.
        if (shown || !window.confirm(source.getAttribute('data-confirm'))) { event.preventDefault(); }
    });
})();
