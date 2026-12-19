<?php
/**
 * Pépite's palette and the Bootstrap components that have to follow it,
 * shared by layout/main.php and the standalone installer pages so a button
 * looks the same before and after installation.
 *
 * Each semantic colour has a fill (--pepite-X), the text colour that sits on
 * that fill (--pepite-on-X) and, for warning only, a separate text-on-page
 * colour. The pairs are chosen per theme for WCAG AA (4.5:1), not derived:
 * the light theme uses deep fills with white text, the dark theme uses bright
 * fills with dark text. White-on-bright is what failed before (blue button
 * 2.8:1, green badge 2.1:1 at night; gold 3.9:1 by day).
 */
?>
<meta name="color-scheme" content="light dark">
<style>
    /* Vendored Bootstrap (5.3+), bridged onto its CSS variable API rather
       than its default blue; nothing here reaches a CDN. Dark mode follows
       the OS through a media query, not a toggle that needs JS on load. */
    :root {
        /* The palette follows the OS, so native UI (scrollbars, selects,
           date pickers, autofill) has to as well, not just inside cards. */
        color-scheme: light dark;

        --pepite-accent: #85600f;
        --pepite-accent-rgb: 133, 96, 15;
        --pepite-on-accent: #fff;
        --pepite-ok: #2a7449;
        --pepite-ok-rgb: 42, 116, 73;
        --pepite-on-ok: #fff;
        --pepite-danger: #b3341f;
        --pepite-danger-rgb: 179, 52, 31;
        --pepite-on-danger: #fff;
        /* Warning is orange, not another gold: the accent already carries
           "brand/action", and a caution must not read as one more action.
           A bright fill with dark text; --pepite-warning-text is the deeper
           shade for warning-coloured text on the page background. */
        --pepite-warning: #e8751a;
        --pepite-warning-rgb: 232, 117, 26;
        --pepite-on-warning: #1c1a17;
        --pepite-warning-text: #9a4500;
        /* What hover/active states are mixed toward: darker by day, lighter
           at night, so the text on the fill keeps its contrast either way. */
        --pepite-shade: #000;

        --bs-body-bg: #fbfaf7;
        --bs-body-bg-rgb: 251, 250, 247;
        --bs-body-color: #1c1a17;
        --bs-body-color-rgb: 28, 26, 23;
        --bs-emphasis-color: #1c1a17;
        --bs-emphasis-color-rgb: 28, 26, 23;
        --bs-secondary-color: #6b6459;
        --bs-secondary-color-rgb: 107, 100, 89;
        --bs-tertiary-bg: #f4f1ea;
        /* Every bg-*/text-* utility with an opacity variant (bg-body-tertiary
           included) reads the -rgb companion, not the hex variable above —
           forgetting it left those utilities on Bootstrap's stock light grey
           even in dark mode, unreadable against dark-mode text. */
        --bs-tertiary-bg-rgb: 244, 241, 234;
        --bs-border-color: #e3ded4;
        --bs-border-color-translucent: #e3ded4;

        --bs-primary: var(--pepite-accent);
        --bs-primary-rgb: var(--pepite-accent-rgb);
        --bs-link-color: var(--pepite-accent);
        --bs-link-color-rgb: var(--pepite-accent-rgb);
        --bs-link-hover-color: var(--pepite-accent);
        --bs-link-hover-color-rgb: var(--pepite-accent-rgb);
        --bs-code-color: var(--pepite-accent);
        --bs-success: var(--pepite-ok);
        --bs-success-rgb: var(--pepite-ok-rgb);
        --bs-danger: var(--pepite-danger);
        --bs-danger-rgb: var(--pepite-danger-rgb);
        --bs-warning: var(--pepite-warning);
        --bs-warning-rgb: var(--pepite-warning-rgb);

        --bs-card-bg: #fff;
        --bs-card-border-color: var(--bs-border-color);
        --bs-card-cap-bg: var(--bs-tertiary-bg);
        --bs-table-color: var(--bs-body-color);
        --bs-table-bg: transparent;
        --bs-table-border-color: var(--bs-border-color);
        --bs-table-hover-bg: var(--bs-tertiary-bg);
    }

    @media (prefers-color-scheme: dark) {
        :root {
            --pepite-accent: #e2b84f;
            --pepite-accent-rgb: 226, 184, 79;
            --pepite-on-accent: #1c1a17;
            --pepite-ok: #6bc48f;
            --pepite-ok-rgb: 107, 196, 143;
            --pepite-on-ok: #0f1b14;
            --pepite-danger: #e0685a;
            --pepite-danger-rgb: 224, 104, 90;
            --pepite-on-danger: #1c1a17;
            --pepite-warning: #f28c38;
            --pepite-warning-rgb: 242, 140, 56;
            --pepite-on-warning: #1c1a17;
            --pepite-warning-text: #f28c38;
            --pepite-shade: #fff;

            --bs-body-bg: #14171c;
            --bs-body-bg-rgb: 20, 23, 28;
            --bs-body-color: #e6e9ee;
            --bs-body-color-rgb: 230, 233, 238;
            --bs-emphasis-color: #f4f6f8;
            --bs-emphasis-color-rgb: 244, 246, 248;
            --bs-secondary-color: #8c93a1;
            --bs-secondary-color-rgb: 140, 147, 161;
            --bs-tertiary-bg: #21252c;
            --bs-tertiary-bg-rgb: 33, 37, 44;
            --bs-border-color: #2b3037;
            --bs-border-color-translucent: #2b3037;

            --bs-card-bg: #1b1f26;
            --bs-heading-color: #e6e9ee;
        }

        /* The checked tick is white in Bootstrap; on the bright dark-theme
           fill that is 1.8:1, so it turns dark like the button text. */
        .form-check-input:checked[type=checkbox] {
            --bs-form-check-bg-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%231c1a17' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
        }
        .form-check-input:checked[type=radio] {
            --bs-form-check-bg-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='2' fill='%231c1a17'/%3e%3c/svg%3e");
        }
    }

    /* Bootstrap bakes each button's colours into its own --bs-btn-* custom
       properties, so --bs-primary at the root never reaches them: hover,
       active, focus ring and disabled state all stayed on Bootstrap's blue
       while only the resting colour was overridden. Setting the variables
       rather than the rendered properties keeps every state on the palette. */
    .btn-primary, .btn-outline-primary { --pepite-c: var(--pepite-accent);  --pepite-c-rgb: var(--pepite-accent-rgb);  --pepite-on: var(--pepite-on-accent);  --pepite-fg: var(--pepite-accent); }
    .btn-success, .btn-outline-success { --pepite-c: var(--pepite-ok);      --pepite-c-rgb: var(--pepite-ok-rgb);      --pepite-on: var(--pepite-on-ok);      --pepite-fg: var(--pepite-ok); }
    .btn-danger,  .btn-outline-danger  { --pepite-c: var(--pepite-danger);  --pepite-c-rgb: var(--pepite-danger-rgb);  --pepite-on: var(--pepite-on-danger);  --pepite-fg: var(--pepite-danger); }
    .btn-warning, .btn-outline-warning { --pepite-c: var(--pepite-warning); --pepite-c-rgb: var(--pepite-warning-rgb); --pepite-on: var(--pepite-on-warning); --pepite-fg: var(--pepite-warning-text); }

    .btn-primary, .btn-success, .btn-danger, .btn-warning {
        --bs-btn-color: var(--pepite-on);
        --bs-btn-bg: var(--pepite-c);
        --bs-btn-border-color: var(--pepite-c);
        --bs-btn-hover-color: var(--pepite-on);
        --bs-btn-hover-bg: color-mix(in srgb, var(--pepite-c) 85%, var(--pepite-shade));
        --bs-btn-hover-border-color: color-mix(in srgb, var(--pepite-c) 80%, var(--pepite-shade));
        --bs-btn-active-color: var(--pepite-on);
        --bs-btn-active-bg: color-mix(in srgb, var(--pepite-c) 75%, var(--pepite-shade));
        --bs-btn-active-border-color: color-mix(in srgb, var(--pepite-c) 70%, var(--pepite-shade));
        --bs-btn-focus-shadow-rgb: var(--pepite-c-rgb);
        --bs-btn-disabled-color: var(--pepite-on);
        --bs-btn-disabled-bg: var(--pepite-c);
        --bs-btn-disabled-border-color: var(--pepite-c);
    }
    .btn-outline-primary, .btn-outline-success, .btn-outline-danger, .btn-outline-warning {
        --bs-btn-color: var(--pepite-fg);
        --bs-btn-border-color: var(--pepite-fg);
        --bs-btn-hover-color: var(--pepite-on);
        --bs-btn-hover-bg: var(--pepite-c);
        --bs-btn-hover-border-color: var(--pepite-c);
        --bs-btn-active-color: var(--pepite-on);
        --bs-btn-active-bg: var(--pepite-c);
        --bs-btn-active-border-color: var(--pepite-c);
        --bs-btn-focus-shadow-rgb: var(--pepite-c-rgb);
        --bs-btn-disabled-color: var(--pepite-fg);
        --bs-btn-disabled-bg: transparent;
        --bs-btn-disabled-border-color: var(--pepite-fg);
    }

    /* Bootstrap's grey (#6c757d) is 3.7:1 on the dark background, and these
       are the most common buttons in the console (Copy, Manage, Delist). */
    .btn-outline-secondary {
        --bs-btn-color: var(--bs-secondary-color);
        --bs-btn-border-color: var(--bs-secondary-color);
        --bs-btn-hover-color: var(--bs-body-bg);
        --bs-btn-hover-bg: var(--bs-secondary-color);
        --bs-btn-hover-border-color: var(--bs-secondary-color);
        --bs-btn-active-color: var(--bs-body-bg);
        --bs-btn-active-bg: var(--bs-secondary-color);
        --bs-btn-active-border-color: var(--bs-secondary-color);
        --bs-btn-focus-shadow-rgb: var(--bs-secondary-color-rgb);
        --bs-btn-disabled-color: var(--bs-secondary-color);
        --bs-btn-disabled-border-color: var(--bs-secondary-color);
    }

    /* Badges: Bootstrap hard-codes white (or black) text per variant at
       compile time, which is wrong as soon as the fill changes with the theme. */
    .text-bg-primary { color: var(--pepite-on-accent) !important; }
    .text-bg-success { color: var(--pepite-on-ok) !important; }
    .text-bg-danger  { color: var(--pepite-on-danger) !important; }
    .text-bg-warning { color: var(--pepite-on-warning) !important; }
    .text-warning    { color: var(--pepite-warning-text) !important; }

    .alert-primary { color: var(--pepite-accent); background-color: rgba(var(--pepite-accent-rgb), .12); border-color: rgba(var(--pepite-accent-rgb), .3); }
    .alert-success { color: var(--pepite-ok); background-color: rgba(var(--pepite-ok-rgb), .12); border-color: rgba(var(--pepite-ok-rgb), .3); }
    .alert-danger  { color: var(--pepite-danger); background-color: rgba(var(--pepite-danger-rgb), .12); border-color: rgba(var(--pepite-danger-rgb), .3); }
    .alert-warning { color: var(--pepite-warning-text); background-color: rgba(var(--pepite-warning-rgb), .12); border-color: rgba(var(--pepite-warning-rgb), .3); }

    /* Bootstrap darkens a link inside an alert against a light alert background;
       on the tinted one used here that left it unreadable in the dark theme.
       It takes the alert's own colour and the underline carries "link". */
    .alert .alert-link { color: inherit; font-weight: 600; text-decoration: underline; }
    .alert .alert-link:hover, .alert .alert-link:focus { text-decoration-thickness: 2px; }

    /* Field errors: Bootstrap's own red is 4.3:1 on the light page. */
    .invalid-feedback { color: var(--pepite-danger); }
    .form-control.is-invalid, .form-select.is-invalid, .form-check-input.is-invalid { border-color: var(--pepite-danger); }

    /* Focus rings: Bootstrap hard-codes its blue on these. */
    .form-control:focus, .form-select:focus {
        border-color: var(--pepite-accent);
        box-shadow: 0 0 0 .25rem rgba(var(--pepite-accent-rgb), .25);
    }
    .form-check-input:checked { background-color: var(--pepite-accent); border-color: var(--pepite-accent); }
    .form-check-input:focus { border-color: var(--pepite-accent); box-shadow: 0 0 0 .25rem rgba(var(--pepite-accent-rgb), .25); }
    .nav-link:focus-visible, .navbar-toggler:focus, .btn-close:focus, .page-link:focus {
        box-shadow: 0 0 0 .25rem rgba(var(--pepite-accent-rgb), .35);
    }
</style>
