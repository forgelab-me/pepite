<?php

declare(strict_types=1);

/**
 * Form feedback for the views: what was wrong, next to the field it is about.
 *
 * Controllers hand the view `$errors`, either keyed by field name
 * (`['email' => 'No account with that e-mail.']`, what the validator gives) or
 * a plain list for a problem that belongs to no single field. A keyed error is
 * shown twice on purpose: in the summary at the top, where it links to its
 * field, and under the field itself, wired to it with aria-describedby.
 *
 * The forms are rendered straight from the POST (no redirect), so CodeIgniter's
 * old() has nothing to give back: ui_value() reads what was posted instead,
 * so a typo does not empty the whole form. Never use it for a password.
 *
 * Every function returns markup that is already escaped.
 */
if (! function_exists('ui_value')) {
    /**
     * The posted value of a field, escaped, or $default before any submit.
     */
    function ui_value(string $field, ?string $default = ''): string
    {
        $posted = service('request')->getPost($field);

        return esc(is_string($posted) ? $posted : (string) $default, 'attr');
    }
}

if (! function_exists('ui_checked')) {
    /**
     * ' checked' for a checkbox: what was posted after a submit, else $default.
     */
    function ui_checked(string $field, bool $default = false): string
    {
        $request = service('request');
        $on      = $request->is('post') ? $request->getPost($field) !== null : $default;

        return $on ? ' checked' : '';
    }
}

if (! function_exists('ui_selected')) {
    /**
     * ' selected' for an <option>: the posted choice after a submit, else $default.
     */
    function ui_selected(string $field, string $option, string $default = ''): string
    {
        $posted = service('request')->getPost($field);

        return (is_string($posted) ? $posted : $default) === $option ? ' selected' : '';
    }
}

if (! function_exists('ui_invalid')) {
    /**
     * ' is-invalid' to append to a field's class list when it has an error.
     *
     * @param array<array-key, string> $errors
     */
    function ui_invalid(array $errors, string $field): string
    {
        return isset($errors[$field]) ? ' is-invalid' : '';
    }
}

if (! function_exists('ui_aria')) {
    /**
     * aria-invalid and aria-describedby for a field: its error message and,
     * if it has one, its help text ($help is the id of the .form-text).
     *
     * @param array<array-key, string> $errors
     */
    function ui_aria(array $errors, string $field, string $help = ''): string
    {
        $ids = [];

        if (isset($errors[$field])) {
            $ids[] = $field . '-error';
        }

        if ($help !== '') {
            $ids[] = $help;
        }

        return (isset($errors[$field]) ? ' aria-invalid="true"' : '')
            . ($ids !== [] ? ' aria-describedby="' . implode(' ', $ids) . '"' : '');
    }
}

if (! function_exists('ui_error')) {
    /**
     * The message under a field, empty when the field is fine.
     *
     * @param array<array-key, string> $errors
     */
    function ui_error(array $errors, string $field): string
    {
        if (! isset($errors[$field])) {
            return '';
        }

        return '<div class="invalid-feedback d-block" id="' . $field . '-error">' . esc($errors[$field]) . '</div>';
    }
}

if (! function_exists('ui_summary')) {
    /**
     * The alert above the form. It takes focus on load (see pepite.js) so a
     * keyboard or screen-reader user lands on it rather than on a page that
     * looks unchanged; each keyed error links to its field.
     *
     * @param array<array-key, string> $errors
     */
    function ui_summary(array $errors): string
    {
        if ($errors === []) {
            return '';
        }

        $items = '';

        foreach ($errors as $field => $message) {
            $text   = esc($message);
            $items .= '<li>' . (is_string($field) ? '<a class="alert-link" href="#' . $field . '">' . $text . '</a>' : $text) . '</li>';
        }

        return '<div class="alert alert-danger" role="alert" tabindex="-1" data-error-summary>'
            . '<p class="fw-semibold mb-1">' . (count($errors) === 1 ? 'There is a problem' : 'There are ' . count($errors) . ' problems') . '</p>'
            . '<ul class="mb-0 ps-3">' . $items . '</ul></div>';
    }
}
