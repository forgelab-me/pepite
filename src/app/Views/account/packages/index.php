<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>My account<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
    <h1 class="h3 mb-0">My account</h1>
    <a class="btn btn-primary" href="<?= site_url('account/keys') ?>"><i aria-hidden="true" class="bi bi-key me-1"></i>My API keys</a>
</div>
<?php $accountEmail = auth()->user()?->email; ?>
<?php if ($accountEmail): ?><p class="text-body-secondary mb-3">Signed in as <strong><?= esc($accountEmail) ?></strong></p><?php endif ?>

<h2 class="h5">Packages I own</h2>
<p class="text-body-secondary">
    You own a package once you push it first, in any feed. Owners can push new versions and delist or
    relist versions; you manage only your own packages here.
</p>

<?php if ($packages === []): ?>
    <div class="card">
        <div class="card-body">
            <p>No package pushed under this account yet.</p>
            <ol class="mb-3">
                <li><a href="<?= site_url('account/keys/create') ?>">Issue an API key</a> for a feed.</li>
                <li>Push a package with it, using the feed's source URL (shown on each feed's page under <a href="<?= site_url('/') ?>">Feeds</a>):
                    <pre class="mb-0 mt-2 small"><code>dotnet nuget push MyPackage.1.0.0.nupkg -s &lt;feed source URL&gt; -k &lt;your API key&gt;</code></pre>
                </li>
            </ol>
            <p class="mb-0 text-body-secondary">Only feeds that are public and accept new packages can be claimed this way.</p>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Package</th><th>Feed</th><th class="text-end">Downloads</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($packages as $package): ?>
                    <tr>
                        <td>
                            <a href="<?= site_url('account/packages/' . $package['id']) ?>"><?= esc($package['package_id']) ?></a>
                            <?php if ($package['feed_visibility'] === 'public'): ?>
                                <a class="ms-1 text-body-secondary" href="<?= site_url('browse/' . $package['feed_slug'] . '/' . $package['package_id_lower']) ?>" title="Public page" aria-label="Public page of <?= esc($package['package_id']) ?>">
                                    <i aria-hidden="true" class="bi bi-box-arrow-up-right"></i>
                                </a>
                            <?php endif ?>
                        </td>
                        <td><?= esc($package['feed_name']) ?></td>
                        <td class="text-end"><?= fmt_int($package['total_downloads']) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('account/packages/' . $package['id']) ?>">Manage</a>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
