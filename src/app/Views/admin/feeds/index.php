<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Feeds — Admin<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Feeds</h1>
    <a class="btn btn-primary" href="<?= site_url('admin/feeds/create') ?>"><i aria-hidden="true" class="bi bi-plus-lg me-1"></i>New feed</a>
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
                <th class="text-end">Packages</th><th></th>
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
                    <td><?= fmt_bool($feed['allow_new_packages']) ?></td>
                    <td><?= esc($feed['allowed_package_types'] ? implode(', ', json_decode($feed['allowed_package_types'], true)) : 'all') ?></td>
                    <td class="text-end"><?= fmt_int($feed['package_count']) ?></td>
                    <td class="text-end"><div class="d-flex flex-wrap justify-content-end gap-2">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/feeds/' . $feed['id'] . '/publishers') ?>" title="Repositories allowed to publish from CI without a stored key">Publishers</a>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/feeds/' . $feed['id'] . '/edit') ?>" title="Visibility, rules, accepted package types">Settings</a>
                        <form method="post" action="<?= site_url('admin/feeds/' . $feed['id'] . '/delete') ?>" class="d-inline"
                              data-confirm="Delete the feed “<?= esc($feed['name'], 'attr') ?>”? This deletes the feed, ALL its packages and every API key restricted only to this feed, permanently."
                              data-confirm-title="Delete feed" data-confirm-button="Delete feed"
                              data-confirm-expect="<?= esc($feed['slug'], 'attr') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="confirm" value="">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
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
