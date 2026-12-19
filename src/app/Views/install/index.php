<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Installation — Pépite</title>
<link rel="stylesheet" href="<?= base_url('vendor/bootstrap/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
<?= view('layout/_theme') ?>
</head>
<body>
<main class="container py-5" style="max-width: 40rem;">

<h1 class="h3 mb-4">Install Pépite</h1>

<div class="card mb-3">
    <div class="card-header">Requirements</div>
    <ul class="list-group list-group-flush">
        <?php foreach ($requirements as $req): ?>
            <li class="list-group-item d-flex align-items-center gap-2">
                <?php if ($req['ok']): ?>
                    <i aria-hidden="true" class="bi bi-check-circle-fill text-success"></i>
                <?php else: ?>
                    <i aria-hidden="true" class="bi bi-x-circle-fill text-danger"></i>
                <?php endif ?>
                <?= esc($req['label']) ?>
            </li>
        <?php endforeach ?>
    </ul>
</div>

<?php if ($errors !== []): ?>
    <?= ui_summary($errors) ?>
<?php endif ?>

<?php if (! in_array(false, array_column($requirements, 'ok'), true)): ?>
<form method="post" action="<?= site_url('install') ?>">
    <?= csrf_field() ?>

    <div class="card mb-3">
        <div class="card-header">Site</div>
        <div class="card-body">
            <label class="form-label" for="base_url">Site URL</label>
            <input class="form-control<?= ui_invalid($errors, 'base_url') ?>" type="url" id="base_url" name="base_url" value="<?= esc($old['base_url'] ?? $baseUrl) ?>" required autocomplete="url" inputmode="url"<?= ui_aria($errors, 'base_url') ?>>
            <?= ui_error($errors, 'base_url') ?>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Database</div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="db_driver">Engine</label>
                <select class="form-select<?= ui_invalid($errors, 'db_driver') ?>" name="db_driver" id="db_driver" aria-controls="mysql-fields"<?= ui_aria($errors, 'db_driver') ?>>
                    <option value="MySQLi" <?= ($old['db_driver'] ?? 'MySQLi') === 'MySQLi' ? 'selected' : '' ?>>MySQL / MariaDB</option>
                    <option value="SQLite3" <?= ($old['db_driver'] ?? '') === 'SQLite3' ? 'selected' : '' ?>>SQLite</option>
                </select>
            </div>
            <?php // Rendered hidden when SQLite is already selected (a form re-shown
          // after an error), so the page never starts out contradicting it. ?>
            <div id="mysql-fields"<?= ($old['db_driver'] ?? 'MySQLi') === 'SQLite3' ? ' hidden' : '' ?>>
                <div class="mb-3">
                    <label class="form-label" for="db_hostname">Host</label>
                    <input class="form-control" type="text" id="db_hostname" name="db_hostname" value="<?= esc($old['db_hostname'] ?? 'localhost') ?>" autocomplete="off" autocapitalize="off" spellcheck="false">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="db_port">Port</label>
                    <input class="form-control" type="number" id="db_port" name="db_port" value="<?= esc($old['db_port'] ?? '3306') ?>" min="1" max="65535" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="db_username">Username</label>
                    <input class="form-control" type="text" id="db_username" name="db_username" value="<?= esc($old['db_username'] ?? '') ?>" autocomplete="off" autocapitalize="off" spellcheck="false">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="db_password">Password</label>
                    <input class="form-control" type="password" id="db_password" name="db_password" autocomplete="new-password">
                </div>
            </div>
            <div class="mb-0">
                <label class="form-label" for="db_database">Database name (or SQLite file path)</label>
                <input class="form-control<?= ui_invalid($errors, 'db_database') ?>" type="text" id="db_database" name="db_database" value="<?= esc($old['db_database'] ?? '') ?>" autocomplete="off" autocapitalize="off" spellcheck="false"<?= ui_aria($errors, 'db_database') ?>>
                <?= ui_error($errors, 'db_database') ?>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Administrator account</div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="admin_email">E-mail</label>
                <input class="form-control<?= ui_invalid($errors, 'admin_email') ?>" type="email" id="admin_email" name="admin_email" value="<?= esc($old['admin_email'] ?? '') ?>" required autocomplete="email" inputmode="email"<?= ui_aria($errors, 'admin_email') ?>>
                <?= ui_error($errors, 'admin_email') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="admin_username">Username</label>
                <input class="form-control<?= ui_invalid($errors, 'admin_username') ?>" type="text" id="admin_username" name="admin_username" value="<?= esc($old['admin_username'] ?? '') ?>" required autocomplete="username" autocapitalize="off" spellcheck="false"<?= ui_aria($errors, 'admin_username') ?>>
                <?= ui_error($errors, 'admin_username') ?>
            </div>
            <div class="mb-0">
                <label class="form-label" for="admin_password">Password (8 characters minimum)</label>
                <input class="form-control<?= ui_invalid($errors, 'admin_password') ?>" type="password" id="admin_password" name="admin_password" required minlength="8" autocomplete="new-password"<?= ui_aria($errors, 'admin_password') ?>>
                <?= ui_error($errors, 'admin_password') ?>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Install</button>
</form>
<?php endif ?>

</main>
<script>
(function () {
    // This page does not load pepite.js: same behaviour, see its "Errors" section.
    var summary = document.querySelector('[data-error-summary]');
    if (summary) { summary.focus(); }

    var driver = document.getElementById('db_driver');
    var fields = document.getElementById('mysql-fields');
    if (!driver || !fields) { return; }
    function sync() { fields.hidden = driver.value !== 'MySQLi'; }
    driver.addEventListener('change', sync);
    sync();
})();
</script>
</body>
</html>
