<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?: 'Pépite' ?></title>
    <link rel="icon" href="<?= base_url('favicon.ico') ?>" sizes="any">
    <link rel="stylesheet" href="<?= base_url('vendor/bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <?= view('layout/_theme') ?>
    <style>
        :root { font-size: 16px; }

        /* Dark: Bootstrap's hamburger icon is a dark stroke — invisible on
           the dark navbar until it is redrawn light. */
        @media (prefers-color-scheme: dark) {
            .navbar {
                --bs-navbar-toggler-icon-bg: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28230, 233, 238, 0.75%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
            }
        }

        /* Column layout so the footer sits at the bottom on short pages
           (the login screen) without floating over long ones. */
        body { min-height: 100vh; display: flex; flex-direction: column; }
        main.site { flex: 1 0 auto; max-width: 62rem; }

        /* Bootstrap's navbar assumes a light background by default and bakes
           that into --bs-navbar-color rather than reading --bs-body-color,
           so in dark mode the nav text stayed dark-on-dark — nearly
           invisible — until this pinned it to the same tokens as the rest
           of the page. */
        .navbar {
            --bs-navbar-color: var(--bs-secondary-color);
            --bs-navbar-hover-color: var(--bs-primary);
            --bs-navbar-active-color: var(--bs-body-color);
            --bs-navbar-brand-color: var(--bs-body-color);
            --bs-navbar-brand-hover-color: var(--bs-primary);
            --bs-navbar-toggler-border-color: var(--bs-border-color);
        }
        .navbar .nav-link.active { font-weight: 600; }
        .navbar .dropdown-toggle { background: none; border: 0; }

        /* The menu inherits the page palette; its active entry is a button
           fill, so it takes the text colour that goes on the accent. */
        .dropdown-menu {
            --bs-dropdown-bg: var(--bs-card-bg);
            --bs-dropdown-color: var(--bs-body-color);
            --bs-dropdown-border-color: var(--bs-border-color);
            --bs-dropdown-link-color: var(--bs-body-color);
            --bs-dropdown-link-hover-color: var(--bs-body-color);
            --bs-dropdown-link-hover-bg: var(--bs-tertiary-bg);
            --bs-dropdown-link-active-color: var(--pepite-on-accent);
            --bs-dropdown-link-active-bg: var(--pepite-accent);
        }
        .navbar-brand { font-weight: 700; }

        /* Visible only while focused (visually-hidden-focusable); without a
           position it would sit in the flow above the sticky navbar. */
        .skip-link:focus {
            position: fixed; top: .5rem; left: .5rem; z-index: 1100;
            padding: .5rem 1rem; border-radius: .375rem;
            background: var(--bs-card-bg); color: var(--bs-body-color);
            box-shadow: 0 0 0 .25rem rgba(var(--pepite-accent-rgb), .35);
        }
        main.site:focus { outline: 0; }
        .navbar .app-version { font-size: .75rem; color: var(--bs-secondary-color); }

        /* The dialog's message keeps the line breaks of the text it was given
           (several warnings are written as short paragraphs). */
        .confirm-message { white-space: pre-line; }

        /* Touch screens: small buttons are the common case in tables (Copy,
           Manage, Delist, Revoke), so they get a 44px target there. Mouse
           users keep the compact size. */
        @media (pointer: coarse) {
            .btn-sm, .input-group-sm > .btn {
                --bs-btn-padding-y: .55rem;
                --bs-btn-padding-x: .85rem;
                min-height: 2.75rem;
                min-width: 2.75rem;
            }
            .navbar .nav-link, .dropdown-item {
                padding-top: .7rem;
                padding-bottom: .7rem;
            }
        }

        /* Numbers in a right-aligned column: equal-width digits, so thousands
           and units line up from one row to the next. */
        .table .text-end { font-variant-numeric: tabular-nums; }

        .search-box { max-width: 24rem; }
        .scroll-20 { max-height: 20rem; overflow-y: auto; }
        .source-compact { min-width: 14rem; max-width: 26rem; }

        /* Update panel: small utilities instead of inline style attributes. */
        .summary-toggle { cursor: pointer; user-select: none; }
        .scroll-300 { max-height: 300px; overflow-y: auto; }
        .col-icon { width: 1.8rem; }
        .col-status { width: 2rem; }
        .w-45 { width: 45%; }
        .code-sm { font-size: .78rem; }
        .changelog-pre { white-space: pre-wrap; max-height: 160px; overflow: auto; }

        .card { box-shadow: 0 1px 2px rgba(20, 16, 8, .06); }
        code, pre { font-family: ui-monospace, "Cascadia Code", Consolas, monospace; }
        .back-link { font-size: .9rem; }
        footer.site a { color: var(--bs-secondary-color); text-decoration: none; }
        footer.site a:hover { color: var(--bs-primary); text-decoration: underline; }
    </style>
    <?= $this->renderSection('head') ?>
</head>
<body>
<a class="skip-link visually-hidden-focusable" href="#main">Skip to content</a>

<?php
    // aria-current="page" on the exact page, "true" on a section that
    // contains it (a feed's settings sit under "Manage feeds"), so the nav
    // says where you are both to the eye (.active) and to a screen reader.
    $path       = trim(uri_string(), '/');
    $navState   = static function (string $uri, array $sections) use ($path): ?string {
        $current = $path === trim($uri, '/') ? 'page' : null;
        foreach ($sections as $section) {
            if ($current === null && ($path === $section || str_starts_with($path, $section . '/'))) {
                $current = 'true';
            }
        }

        return $current;
    };
    $navAttrs   = static fn (?string $state): string => $state === null ? '' : ' active" aria-current="' . $state;
    $navLink    = static fn (string $label, string $uri, array $sections = []): string => '<li class="nav-item"><a class="nav-link'
        . $navAttrs($navState($uri, $sections)) . '" href="' . site_url(trim($uri, '/')) . '">' . esc($label) . '</a></li>';
    $menuLink   = static fn (string $label, string $uri): string => '<li><a class="dropdown-item'
        . $navAttrs($navState($uri, [$uri])) . '" href="' . site_url($uri) . '">' . esc($label) . '</a></li>';

    // The admin pages are siblings of each other, not of the public ones:
    // one "Admin" menu keeps the bar to five entries instead of nine.
    $adminPages  = ['Manage feeds' => 'admin/feeds', 'API keys' => 'admin/keys', 'Admins' => 'admin/users', 'Audit' => 'admin/audit', 'Updates' => 'admin/updates'];
    $inAdmin     = $path === 'admin' || str_starts_with($path, 'admin/');
?>
<nav class="navbar navbar-expand-md border-bottom sticky-top" style="background: var(--bs-card-bg);" aria-label="Main">
    <div class="container-md">
        <a class="navbar-brand" href="<?= site_url('/') ?>">
            Pépite <span class="app-version"><?= esc(\Config\Updater::VERSION) ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav-main"
                aria-controls="nav-main" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="nav-main">
            <ul class="navbar-nav gap-md-2">
                <?= $navLink('Feeds', '/', ['browse']) ?>
                <?= $navLink('Search', 'search') ?>
                <?php if (function_exists('auth') && auth()->loggedIn()): ?>
                    <?= $navLink('My account', 'account', ['account']) ?>
                    <?php if (auth()->user()->inGroup('admin')): ?>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle<?= $inAdmin ? ' active' : '' ?>" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false"
                                    <?= $inAdmin ? 'aria-current="true"' : '' ?>>Admin</button>
                            <ul class="dropdown-menu dropdown-menu-md-end">
                                <?php foreach ($adminPages as $label => $uri): ?>
                                    <?= $menuLink($label, $uri) ?>
                                <?php endforeach ?>
                            </ul>
                        </li>
                    <?php endif ?>
                    <li class="nav-item">
                        <?php // A POST, not a link: a GET that logs out can be triggered from any page. ?>
                        <form method="post" action="<?= site_url('logout') ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="nav-link">Log out</button>
                        </form>
                    </li>
                <?php else: ?>
                    <?= $navLink('Log in', 'login') ?>
                <?php endif ?>
            </ul>
        </div>
    </div>
</nav>

<main id="main" tabindex="-1" class="site container-md py-4">
    <?php
        $flashMessage = session()->getFlashdata('message') ?? session()->getFlashdata('success');
        $flashWarning = session()->getFlashdata('warning');
        $flashError   = session()->getFlashdata('error');
    ?>
    <?php if ($flashMessage): ?>
        <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
            <i aria-hidden="true" class="bi bi-check-circle-fill flex-shrink-0"></i><div><?= esc($flashMessage) ?></div>
        </div>
    <?php endif ?>
    <?php if ($flashWarning): ?>
        <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
            <i aria-hidden="true" class="bi bi-exclamation-triangle-fill flex-shrink-0"></i><div><?= esc($flashWarning) ?></div>
        </div>
    <?php endif ?>
    <?php // The update panel (forgelab-me/ci4-updater) reports every outcome —
          // applied, failed download, rollback, refused signature — as
          // 'error'/'success' flashdata and a redirect. It renders none of
          // it itself: skipping these two silently swallows the result. ?>
    <?php if ($flashError): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
            <i aria-hidden="true" class="bi bi-exclamation-octagon-fill flex-shrink-0"></i><div><?= esc($flashError) ?></div>
        </div>
    <?php endif ?>
    <?php // `content` is used by the updater panel, `main` by Shield's views. ?>
    <?= $this->renderSection('content') ?>
    <?= $this->renderSection('main') ?>
</main>

<footer class="site border-top py-3">
    <div class="container-md d-flex flex-wrap justify-content-between gap-2">
        <span class="text-body-secondary">&copy; <?= date('Y') ?> ForgeLab — MIT</span>
        <a href="https://github.com/forgelab-me/pepite" target="_blank" rel="noopener noreferrer">
            <i aria-hidden="true" class="bi bi-github me-1"></i>forgelab-me/pepite
        </a>
    </div>
</footer>

<?php // One confirmation dialog for every destructive action; public/js/pepite.js
      // fills and opens it for any form carrying data-confirm. ?>
<div class="modal fade" id="confirm-modal" tabindex="-1" aria-labelledby="confirm-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="confirm-title">Please confirm</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="confirm-message mb-0" id="confirm-message"></p>
                <div class="mt-3" id="confirm-typed" hidden>
                    <label class="form-label" for="confirm-input">Type <code id="confirm-expect"></code> to confirm</label>
                    <input class="form-control" type="text" id="confirm-input" autocomplete="off" autocapitalize="off" spellcheck="false">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirm-ok">Confirm</button>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('js/pepite.js') ?>?v=<?= esc(\Config\Updater::VERSION, 'url') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
