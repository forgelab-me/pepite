<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>My API keys<?= $this->endSection() ?>
<?= $this->section('content') ?>

<a class="d-inline-block mb-3 text-body-secondary text-decoration-none" href="<?= site_url('account') ?>">&larr; My account</a>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
    <h1 class="h3 mb-0">My API keys</h1>
    <a class="btn btn-primary" href="<?= site_url('account/keys/create') ?>"><i aria-hidden="true" class="bi bi-plus-lg me-1"></i>New key</a>
</div>
<p class="text-body-secondary mb-3">
    A key lets <code>dotnet nuget push</code> publish as you. Keys you issue here are limited to one feed.
    The key itself is shown only once, when issued; revoke one at any time if it leaks.
</p>

<?php if ($keys === []): ?>
    <p class="text-body-secondary">No key issued yet.</p>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Name</th><th>Feed</th><th>Can</th><th>Last used</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($keys as $key): ?>
                    <tr>
                        <td><?= esc($key['name']) ?></td>
                        <td>
                            <?php if (empty($rules[$key['id']])): ?>
                                <span class="badge text-bg-warning" title="Issued without a feed restriction: works on every feed">All feeds</span>
                            <?php else: ?>
                                <?php foreach ($rules[$key['id']] as $rule): ?>
                                    <?= $rule['feed_name'] === null ? 'All feeds' : esc($rule['feed_name']) ?><br>
                                <?php endforeach ?>
                            <?php endif ?>
                        </td>
                        <td><?= esc(implode(', ', $permissions[(int) $key['id']] ?? []) ?: '—') ?></td>
                        <td><?= fmt_time($key['last_used_at'] ?? null) ?></td>
                        <td class="text-end">
                            <form method="post" action="<?= site_url('account/keys/' . $key['id'] . '/revoke') ?>"
                                  data-confirm="Revoke the key “<?= esc($key['name'], 'attr') ?>”? Anything still using it stops working immediately."
                                  data-confirm-title="Revoke API key" data-confirm-button="Revoke key">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Revoke</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
