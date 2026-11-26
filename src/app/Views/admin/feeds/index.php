<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Feeds — Admin<?= $this->endSection() ?>
<?= $this->section('content') ?>

<a class="d-inline-block mb-3 text-body-secondary text-decoration-none" href="<?= site_url('admin/updates') ?>">&larr; Admin</a>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Feeds</h1>
    <a class="btn btn-primary" href="<?= site_url('admin/feeds/create') ?>"><i class="bi bi-plus-lg me-1"></i>New feed</a>
</div>
<p class="text-body-secondary">
    A feed is an independent NuGet package source with its own catalogue, visibility and publishing rules.
    The field under each name is the source URL to add to NuGet. Click a feed's name to browse and moderate its packages.
</p>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Feed</th><th>Visibility</th><th>New identifiers</th><th>Accepted types</th>
                <th>Packages</th><th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($feeds as $feed): ?>
                <tr>
                    <td>
                        <a href="<?= site_url('admin/feeds/' . $feed['id'] . '/packages') ?>"><?= esc($feed['name']) ?></a>
                        <br><code class="text-body-secondary"><?= esc($feed['slug']) ?></code>
                        <?= view('web/feeds/_source', ['feed' => $feed, 'compact' => true]) ?>
                    </td>
                    <td>
                        <span class="badge <?= $feed['visibility'] === 'private' ? 'text-bg-danger' : 'text-bg-success' ?>">
                            <?= $feed['visibility'] === 'private' ? 'private' : 'public' ?>
                        </span>
                    </td>
                    <td><?= $feed['allow_new_packages'] ? 'yes' : 'no' ?></td>
                    <td><?= esc($feed['allowed_package_types'] ? implode(', ', json_decode($feed['allowed_package_types'], true)) : 'all') ?></td>
                    <td><?= (int) $feed['package_count'] ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/feeds/' . $feed['id'] . '/publishers') ?>" title="Repositories allowed to publish from CI without a stored key">Publishers</a>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/feeds/' . $feed['id'] . '/edit') ?>" title="Visibility, rules, accepted package types">Settings</a>
                        <form method="post" action="<?= site_url('admin/feeds/' . $feed['id'] . '/delete') ?>" class="d-inline"
                              onsubmit="var t = prompt('This deletes the feed, ALL its packages and every API key restricted only to this feed, permanently.\n\nType &quot;<?= esc($feed['slug'], 'js') ?>&quot; to confirm:'); if (t === null) { return false; } this.confirm.value = t; return true;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="confirm" value="">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
