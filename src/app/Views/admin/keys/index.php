<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>API keys — Admin<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">API keys</h1>
    <a class="btn btn-primary" href="<?= site_url('admin/keys/create') ?>"><i aria-hidden="true" class="bi bi-plus-lg me-1"></i>New key</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Name</th><th>Account</th><th>Feed &middot; identifiers</th><th>Last used</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($keys as $key): ?>
                <tr>
                    <td><?= esc($key['name']) ?></td>
                    <td><?= esc($key['username']) ?></td>
                    <td>
                        <?php if (empty($rules[$key['id']])): ?>
                            <span class="badge text-bg-warning" title="No restriction: this key can publish to, and read, every feed">Unrestricted — all feeds</span>
                        <?php else: ?>
                            <?php foreach ($rules[$key['id']] as $rule): ?>
                                <?php $ruleFeedId = $rule['feed_id'] === null ? null : (int) $rule['feed_id']; ?>
                                <strong><?= $ruleFeedId === null ? 'All feeds' : esc($feedNames[$ruleFeedId] ?? ('feed #' . $ruleFeedId)) ?></strong>
                                &middot; <code><?= esc($rule['id_pattern'] ?? '*') ?></code><?= $rule['can_create_package'] ? '' : ' (cannot create)' ?><br>
                            <?php endforeach ?>
                        <?php endif ?>
                    </td>
                    <td><?= fmt_time($key['last_used_at'] ?? null) ?></td>
                    <td class="text-end"><div class="d-flex flex-wrap justify-content-end gap-2">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/keys/' . $key['id'] . '/edit') ?>">Edit</a>
                        <form method="post" action="<?= site_url('admin/keys/' . $key['id'] . '/revoke') ?>" class="d-inline"
                              data-confirm="Revoke the key “<?= esc($key['name'], 'attr') ?>”? Anything still using it stops working immediately."
                              data-confirm-title="Revoke API key" data-confirm-button="Revoke key">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Revoke</button>
                        </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
