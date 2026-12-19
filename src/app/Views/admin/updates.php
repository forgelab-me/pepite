<?= $this->extend($layout) ?>

<?php /*
The update panel, shipped by forgelab-me/ci4-updater, published and adapted
for Pépite's own theme: the package's default reserves `-warning` both for
"this is the brand/action colour" and for genuine caution (a pending
migration, a destructive restore). Split here — `-primary` for the former,
`-warning` for the latter — and `table-dark`/`text-light` swapped for classes
that follow light/dark instead of forcing dark, since Pépite's layout follows
the OS rather than a fixed theme. Structure and behaviour are the package's
own; re-run `php spark updater:setup --views -f` and reapply this if a future
`composer update` changes it upstream. */ ?>

<?= $this->section('head') ?>
<meta name="csrf-field" content="<?= csrf_token() ?>">
<meta name="csrf-hash"  content="<?= csrf_hash() ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex align-items-center gap-2 mb-3">
    <i aria-hidden="true" class="bi bi-arrow-repeat text-primary fs-4"></i>
    <h1 class="h5 mb-0">Updates</h1>
</div>

<?php if (! empty($keyProblem)): ?>
    <?php // No update can succeed while this holds, so it is stated on load
          // rather than left to surface as a failed update later. ?>
<div class="alert alert-danger d-flex align-items-start gap-2 py-2 mb-3">
    <i aria-hidden="true" class="bi bi-key-fill flex-shrink-0 mt-1"></i>
    <div>
        <strong>Updates cannot be applied.</strong>
        <div class="small mt-1"><?= esc($keyProblem) ?></div>
    </div>
</div>
<?php endif; ?>

<?php if (! empty($serverProblem)): ?>
<div class="alert alert-warning d-flex align-items-start gap-2 py-2 mb-3">
    <i aria-hidden="true" class="bi bi-shield-exclamation flex-shrink-0 mt-1"></i>
    <div>
        <strong>This update server is not trustworthy over this connection.</strong>
        <div class="small mt-1"><?= esc($serverProblem) ?></div>
    </div>
</div>
<?php endif; ?>

<?php if ($pendingCount > 0 && ! $upgradePending): ?>
<div class="alert alert-warning d-flex align-items-center gap-2 py-2 mb-3">
    <i aria-hidden="true" class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
    <div><?= $pendingCount ?> pending SQL migration<?= $pendingCount > 1 ? 's' : '' ?>.</div>
</div>
<?php endif; ?>

<?php // ── Step 2: upgrade pending — show diff & apply ── ?>
<?php if ($upgradePending): ?>
<?php
    $diff         = $upgradePending['diff'];
    $changedFiles = array_merge($diff['added'], $diff['modified'], $diff['deleted']);
    $totalChanges = count($changedFiles);
?>
<div class="card mb-4 border-primary">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2 bg-primary bg-opacity-10 border-primary">
        <span class="fw-bold">
            <i aria-hidden="true" class="bi bi-cloud-check-fill me-2"></i>
            Update v<?= esc($upgradePending['version']) ?> downloaded and ready
        </span>
        <form method="post" action="<?= site_url('admin/updates/cancel') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-outline-secondary">
                <i aria-hidden="true" class="bi bi-x-lg me-1"></i>Cancel
            </button>
        </form>
    </div>
    <div class="card-body">

        <!-- Diff summary badges -->
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge text-bg-success fs-6 px-3 py-2">
                <i aria-hidden="true" class="bi bi-plus-lg me-1"></i><?= count($diff['added']) ?> added
            </span>
            <span class="badge text-bg-warning fs-6 px-3 py-2">
                <i aria-hidden="true" class="bi bi-pencil me-1"></i><?= count($diff['modified']) ?> modified
            </span>
            <span class="badge text-bg-danger fs-6 px-3 py-2">
                <i aria-hidden="true" class="bi bi-dash-lg me-1"></i><?= count($diff['deleted']) ?> deleted
            </span>
            <span class="badge text-bg-secondary fs-6 px-3 py-2">
                <?= $diff['unchanged'] ?> unchanged
            </span>
        </div>

        <?php if (! empty($upgradePending['roots'])): ?>
            <?php // Deletions are computed inside these directories and nowhere
                  // else, so what is covered is part of reading the counts above. ?>
            <p class="text-body-secondary small mb-3">
                <i aria-hidden="true" class="bi bi-folder me-1"></i>
                Covers <?= esc(implode(', ', array_merge($upgradePending['roots'], $upgradePending['files'] ?? []))) ?> —
                anything outside is left untouched.
            </p>
        <?php endif; ?>

        <!-- File list (collapsible) -->
        <?php if ($totalChanges > 0): ?>
        <details <?= $totalChanges <= 15 ? 'open' : '' ?> class="mb-3">
            <summary class="text-body-secondary small mb-2 summary-toggle">
                <i aria-hidden="true" class="bi bi-list-ul me-1"></i><?= $totalChanges ?> file<?= $totalChanges > 1 ? 's' : '' ?> affected
            </summary>
            <div class="bg-body-tertiary rounded scroll-300">
                <table class="table table-sm mb-0">
                    <tbody>
                    <?php foreach ($diff['added'] as $f): ?>
                    <tr>
                        <td class="ps-2 col-icon"><i aria-hidden="true" class="bi bi-plus-circle-fill text-success small"></i></td>
                        <td><code class="text-success code-sm"><?= esc($f) ?></code></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php foreach ($diff['modified'] as $f): ?>
                    <tr>
                        <td class="ps-2 col-icon"><i aria-hidden="true" class="bi bi-pencil-fill text-warning small"></i></td>
                        <td><code class="text-warning code-sm"><?= esc($f) ?></code></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php foreach ($diff['deleted'] as $f): ?>
                    <tr>
                        <td class="ps-2 col-icon"><i aria-hidden="true" class="bi bi-dash-circle-fill text-danger small"></i></td>
                        <td><code class="text-body-secondary text-decoration-line-through code-sm"><?= esc($f) ?></code></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </details>
        <?php endif; ?>

        <div class="alert alert-secondary py-2 small mb-3">
            <i aria-hidden="true" class="bi bi-info-circle me-1"></i>
            A backup of modified files will be created in <code>writable/backups/</code> before any change.
            Pending SQL migrations will be applied automatically.
        </div>

        <form method="post" action="<?= site_url('admin/updates/apply') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-success"
                    data-confirm="<?= esc('Apply update v' . $upgradePending['version'] . "?\nModified files will be backed up before being overwritten.", 'attr') ?>"
                    data-confirm-title="Apply update" data-confirm-button="Apply update" data-confirm-variant="success">
                <i aria-hidden="true" class="bi bi-play-fill me-1"></i>Apply update v<?= esc($upgradePending['version']) ?>
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="row g-3 mb-3">

    <!-- System info -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><i aria-hidden="true" class="bi bi-info-circle me-1"></i>System info</div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-3">
                    <tbody>
                        <tr>
                            <td class="text-body-secondary w-45"><?= esc($appName) ?></td>
                            <td>
                                <span class="badge text-bg-primary">v<?= esc($appVersion) ?></span>
                                <small class="text-body-secondary ms-1"><?= esc($appDate) ?></small>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-body-secondary">PHP</td>
                            <td><?= esc($phpVersion) ?></td>
                        </tr>
                        <tr>
                            <td class="text-body-secondary">CodeIgniter</td>
                            <td><?= esc($ciVersion) ?></td>
                        </tr>
                        <tr>
                            <td class="text-body-secondary"><?= esc($dbDriver) ?></td>
                            <td><?= esc($dbVersion) ?></td>
                        </tr>
                    </tbody>
                </table>

                <?php if (! $upgradePending): ?>
                <button id="btn-check-remote" class="btn btn-outline-primary btn-sm">
                    <i aria-hidden="true" class="bi bi-cloud-arrow-down me-1"></i>Check for updates
                </button>
                <div id="remote-result" class="mt-2"></div>
                <?php else: ?>
                <p class="text-body-secondary small mb-0">
                    <i aria-hidden="true" class="bi bi-hourglass-split me-1"></i>
                    Update v<?= esc($upgradePending['version']) ?> waiting to be applied.
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Cache -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><i aria-hidden="true" class="bi bi-lightning-charge me-1"></i>Application cache</div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-3">
                    <tbody>
                        <tr>
                            <td class="text-body-secondary w-45">Adapter</td>
                            <td><?= esc($cacheAdapter) ?></td>
                        </tr>
                        <tr>
                            <td class="text-body-secondary">Size (files)</td>
                            <td>
                                <?= fmt_bytes($cacheSize) ?>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <form method="post" action="<?= site_url('admin/updates/clear-cache') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-warning btn-sm"
                            data-confirm="Clear the application cache?" data-confirm-title="Clear cache"
                            data-confirm-button="Clear cache" data-confirm-variant="warning">
                        <i aria-hidden="true" class="bi bi-trash3 me-1"></i>Clear cache
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Migrations -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span><i aria-hidden="true" class="bi bi-database me-1"></i>Database migrations (<?= count($migrations) ?>)</span>
        <div class="d-flex align-items-center gap-2">
            <?php if ($pendingCount > 0): ?>
            <form method="post" action="<?= site_url('admin/updates/migrate') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-warning btn-sm"
                        data-confirm="Apply <?= $pendingCount ?> migration<?= $pendingCount > 1 ? 's' : '' ?>?" data-confirm-title="Apply migrations"
                        data-confirm-button="Apply" data-confirm-variant="warning">
                    <i aria-hidden="true" class="bi bi-play-fill me-1"></i>Apply <?= $pendingCount ?> migration<?= $pendingCount > 1 ? 's' : '' ?>
                </button>
            </form>
            <?php else: ?>
            <span class="badge text-bg-success px-3 py-2"><i aria-hidden="true" class="bi bi-check-lg me-1"></i>Database up to date</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="px-3 pt-2 pb-0 d-flex gap-1" id="migration-tabs" role="group" aria-label="Filter migrations">
        <button type="button" class="btn btn-sm btn-primary active" data-filter="all" aria-pressed="true">
            All <span class="badge text-bg-secondary ms-1"><?= count($migrations) ?></span>
        </button>
        <button type="button" class="btn btn-sm btn-outline-primary" data-filter="pending" aria-pressed="false">
            Pending <span class="badge text-bg-warning ms-1"><?= $pendingCount ?></span>
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-filter="applied" aria-pressed="false">
            Applied <span class="badge text-bg-secondary ms-1"><?= count($migrations) - $pendingCount ?></span>
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-sm mb-0" id="migration-table">
            <thead>
                <tr>
                    <th class="col-status"><span class="visually-hidden">Status</span></th>
                    <th>Version</th>
                    <th>Name</th>
                    <th>Applied at</th>
                    <th>Batch</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($migrations as $m): ?>
            <tr data-status="<?= $m['applied'] ? 'applied' : 'pending' ?>">
                <td class="text-center">
                    <?php if ($m['applied']): ?>
                        <i aria-hidden="true" class="bi bi-check-circle-fill text-success" title="Applied"></i>
                    <?php else: ?>
                        <i aria-hidden="true" class="bi bi-clock-fill text-warning" title="Pending"></i>
                    <?php endif; ?>
                </td>
                <td><code class="text-body-secondary small"><?= esc($m['version']) ?></code></td>
                <td class="<?= $m['applied'] ? '' : 'fw-bold text-warning' ?>">
                    <?= esc(str_replace('_', ' ', $m['name'])) ?>
                </td>
                <td class="text-body-secondary small">
                    <?php if ($m['applied']): ?>
                        <?= fmt_time($m['ran_at'], 'full', '—') ?>
                    <?php else: ?>
                        <span class="badge text-bg-warning">Pending</span>
                    <?php endif; ?>
                </td>
                <td class="text-body-secondary small">
                    <?= $m['batch'] !== null ? '#' . $m['batch'] : '—' ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($migrations)): ?>
            <tr><td colspan="5" class="text-center text-body-secondary py-3">No migrations found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Backups -->
<?php if (! empty($backups)): ?>
<div class="card mt-3">
    <?php $backupTotal = array_sum(array_column($backups, 'size')); ?>
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span>
            <i aria-hidden="true" class="bi bi-archive me-1"></i>Backups (<?= count($backups) ?>)
            <span class="text-body-secondary small ms-1">
                <?= fmt_bytes($backupTotal) ?> on disk
            </span>
        </span>
        <span class="text-body-secondary small">
            Taken automatically before each update
            <?php if (! empty($keepBackups)): ?>
                · oldest removed past <?= (int) $keepBackups ?> after a successful update
            <?php else: ?>
                · kept indefinitely
            <?php endif; ?>
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Taken</th>
                    <th>Update</th>
                    <th>Files</th>
                    <th>Size</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($backups as $b): ?>
            <tr>
                <td>
                    <code class="text-body-secondary small"><?= esc(substr($b['name'], 7)) ?></code>
                </td>
                <td class="small">
                    <?php if ($b['to_version']): ?>
                        <span class="text-body-secondary"><?= esc($b['from_version'] ?? '?') ?></span>
                        <i aria-hidden="true" class="bi bi-arrow-right mx-1 text-body-secondary"></i>
                        <span class="text-primary"><?= esc($b['to_version']) ?></span>
                    <?php else: ?>
                        <span class="text-body-secondary">—</span>
                    <?php endif; ?>
                </td>
                <td class="text-body-secondary small">
                    <?= (int) $b['files'] ?>
                    <?php if ($b['migrations'] > 0): ?>
                        <span class="badge text-bg-danger ms-1"
                              title="That update shipped <?= (int) $b['migrations'] ?> migration file(s). Restoring reverts code only — the database is left as it is.">
                            <i aria-hidden="true" class="bi bi-database-exclamation me-1"></i><?= (int) $b['migrations'] ?> migration<?= $b['migrations'] > 1 ? 's' : '' ?>
                        </span>
                    <?php endif; ?>
                </td>
                <td class="text-body-secondary small">
                    <?= fmt_bytes($b['size']) ?>
                </td>
                <td class="text-end">
                    <?php
                        // Spelled out at the point of no return, not just in the
                        // footnote: a rollback reverts code, never the database.
                        $warning = 'Restore this backup?\n\n'
                            . 'Files changed by that update will be put back as they were'
                            . ($b['has_manifest'] ? ', and files it added will be removed' : '')
                            . '.\n\n';

                        if ($b['batch'] !== null) {
                            $warning .= 'That update ran migrations. Tick the box to run their down() '
                                . 'methods as part of this restore — dropping whatever they added, data '
                                . 'included. Leave it unticked and the schema stays ahead of the restored '
                                . 'code.\n\n';
                        } elseif ($b['migrations'] > 0) {
                            $warning .= 'WARNING: that update shipped ' . (int) $b['migrations'] . ' migration file(s). '
                                . 'Restoring does NOT roll the database back, so your schema will stay ahead '
                                . 'of the restored code. Revert those migrations yourself if needed.\n\n';
                        } else {
                            $warning .= 'Database migrations are never reverted by a restore.\n\n';
                        }

                        $warning .= 'This cannot be undone.';
                        // The text above is written with literal \n markers; the
                        // dialog wants real line breaks.
                        $warning = str_replace('\n', "\n", $warning);
                    ?>
                    <form method="post" action="<?= site_url('admin/updates/rollback') ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="backup" value="<?= esc($b['name']) ?>">
                        <?php if ($b['batch'] !== null): ?>
                            <div class="form-check form-check-inline small me-1" title="Runs the down() method of every migration that update ran, before the files are restored.">
                                <input class="form-check-input" type="checkbox" value="1"
                                       name="revert_migrations" id="revert-<?= esc($b['name']) ?>">
                                <label class="form-check-label text-warning" for="revert-<?= esc($b['name']) ?>">
                                    revert migrations
                                </label>
                            </div>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-sm btn-outline-warning"
                                data-confirm="<?= esc($warning, 'attr') ?>" data-confirm-title="Restore backup"
                                data-confirm-button="Restore" data-confirm-variant="warning">
                            <i aria-hidden="true" class="bi bi-arrow-counterclockwise me-1"></i>Restore
                        </button>
                    </form>
                    <form method="post" action="<?= site_url('admin/updates/backups/delete') ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="backup" value="<?= esc($b['name']) ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete this backup" aria-label="Delete this backup"
                                data-confirm="Delete this backup?&#10;&#10;You will no longer be able to restore the update it precedes."
                                data-confirm-title="Delete backup" data-confirm-button="Delete backup">
                            <i aria-hidden="true" class="bi bi-trash3"></i>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer small">
        <span class="text-warning"><i aria-hidden="true" class="bi bi-database-exclamation me-1"></i><strong>Restoring reverts code, never the database.</strong></span>
        <span class="text-body-secondary">
            Migrations applied by an update stay applied, so a restored install can
            end up running older code against a newer schema. Roll those migrations
            back yourself when that matters.
        </span>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// ── Migration filter tabs ────────────────────────────────────────────────────
document.querySelectorAll('#migration-tabs button').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('#migration-tabs button').forEach(b => {
            b.classList.remove('active', 'btn-primary');
            b.setAttribute('aria-pressed', 'false');
            b.classList.add(b.dataset.filter === 'applied' ? 'btn-outline-secondary' : 'btn-outline-primary');
        });
        this.classList.remove('btn-outline-primary', 'btn-outline-secondary');
        this.classList.add('active', 'btn-primary');
        this.setAttribute('aria-pressed', 'true');

        const filter = this.dataset.filter;
        document.querySelectorAll('#migration-table tbody tr[data-status]').forEach(row => {
            row.style.display = (filter === 'all' || row.dataset.status === filter) ? '' : 'none';
        });
    });
});

// ── Remote version check ─────────────────────────────────────────────────────
document.getElementById('btn-check-remote')?.addEventListener('click', function () {
    const btn    = this;
    const result = document.getElementById('remote-result');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Checking…';
    result.innerHTML = '';

    fetch(<?= json_encode(site_url('admin/updates/check-remote'), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>)
        .then(r => r.json())
        .then(data => {
            if (data.error) {
                result.innerHTML = `<div class="alert alert-secondary py-2 small mb-0">${h(data.error)}</div>`;
                return;
            }

            const current = '<?= esc($appVersion, 'js') ?>';
            const semverCmp = (a, b) => {
                const pa = a.split('.').map(Number), pb = b.split('.').map(Number);
                for (let i = 0; i < Math.max(pa.length, pb.length); i++) {
                    const d = (pa[i] || 0) - (pb[i] || 0);
                    if (d !== 0) return d;
                }
                return 0;
            };
            const isNewer = semverCmp(data.version, current) > 0;

            // Releases are not cumulative for a directory the latest one
            // doesn't cover: jumping straight to it leaves that directory at
            // whatever version it is on now. Only the server can see this —
            // the panel only ever hears about one release.
            // The server can hand back an intermediate release instead of the
            // newest one when that release must not be jumped over. Saying so
            // avoids the reasonable "why is it offering me an old version?".
            let stepNotice = '';
            if (isNewer && data.required_step) {
                stepNotice = `
                    <div class="alert alert-primary py-2 mt-2 mb-0 small">
                        <i aria-hidden="true" class="bi bi-signpost-split me-1"></i>
                        The update server serves this release on its own because it must not be
                        skipped.${data.latest_version
                            ? ` Once it is applied, v${h(data.latest_version)} becomes available.`
                            : ' Check again once it is applied to continue.'}
                    </div>`;
            }

            let skipWarning = '';
            const missed = Array.isArray(data.missed_roots) ? data.missed_roots : [];
            if (isNewer && missed.length) {
                const skipped = Array.isArray(data.skipped_versions) ? data.skipped_versions : [];
                skipWarning = `
                    <div class="alert alert-warning py-2 mt-2 mb-0 small">
                        <i aria-hidden="true" class="bi bi-exclamation-triangle me-1"></i>
                        <strong>v${h(data.version)} does not cover ${h(missed.join(', '))}.</strong>
                        ${skipped.length
                            ? `Version${skipped.length > 1 ? 's' : ''} ${h(skipped.join(', '))} did, and installing
                               v${h(data.version)} skips ${skipped.length > 1 ? 'them' : 'it'}.`
                            : 'An intermediate release did.'}
                        ${h(missed.join(', '))} will stay exactly as ${missed.length > 1 ? 'they are' : 'it is'} —
                        apply the intermediate release${skipped.length > 1 ? 's' : ''} first if that matters.
                    </div>`;
            }

            let downloadForm = '';
            if (isNewer) {
                const csrfField = document.querySelector('meta[name="csrf-field"]').content;
                const csrfHash  = document.querySelector('meta[name="csrf-hash"]').content;
                downloadForm = `
                    <form method="post" action="<?= site_url('admin/updates/download') ?>" class="mt-2" id="download-form">
                        <input type="hidden" name="${h(csrfField)}" value="${h(csrfHash)}">
                        <input type="hidden" name="version"      value="${h(data.version)}">
                        <input type="hidden" name="zip_url"      value="${h(data.zip_url)}">
                        <input type="hidden" name="manifest_url" value="${h(data.manifest_url || '')}">
                        <button type="submit" class="btn btn-success btn-sm" id="btn-download">
                            <i aria-hidden="true" class="bi bi-cloud-arrow-down me-1"></i>Download v${h(data.version)} and prepare
                        </button>
                    </form>`;
            }

            result.innerHTML = `
                <div class="alert ${isNewer ? 'alert-success' : 'alert-secondary'} py-2 mb-0">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <strong>Latest version: v${h(data.version)}</strong>
                        ${isNewer
                            ? (data.required_step
                                ? '<span class="badge text-bg-primary"><i aria-hidden="true" class="bi bi-signpost-split me-1"></i>Required step</span>'
                                : '<span class="badge text-bg-success">New version available!</span>')
                            : '<span class="badge text-bg-secondary">You are up to date</span>'}
                        ${data.date ? `<span class="text-body-secondary small">Released ${h(data.date)}</span>` : ''}
                    </div>
                    ${data.changelog ? `<details class="mt-2">
                        <summary class="opacity-75 small summary-toggle">Changelog</summary>
                        <pre class="mt-1 p-2 rounded small mb-0 bg-body-tertiary changelog-pre">${h(data.changelog)}</pre>
                    </details>` : ''}
                    ${stepNotice}
                    ${skipWarning}
                    ${downloadForm}
                </div>`;

            // Disable button on submit — must be done via submit event, not onclick,
            // because setting disabled in onclick prevents form submission in Chrome/Firefox.
            const dlForm = document.getElementById('download-form');
            if (dlForm) {
                dlForm.addEventListener('submit', function () {
                    const b = document.getElementById('btn-download');
                    if (b) {
                        b.disabled = true;
                        b.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Downloading…';
                    }
                });
            }
        })
        .catch(() => {
            result.innerHTML = '<div class="alert alert-danger py-2 small mb-0">Network error while checking.</div>';
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i aria-hidden="true" class="bi bi-cloud-arrow-down me-1"></i>Check for updates';
        });
});

function h(s) {
    return String(s)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
</script>
<?= $this->endSection() ?>
