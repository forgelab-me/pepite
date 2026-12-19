<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Pépite<?= $this->endSection() ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-1">Feeds</h1>
<p class="text-body-secondary mb-3">
    A feed is an independent NuGet package source. Open one to browse its packages, or copy its URL
    straight into NuGet. Private feeds are not listed here.
</p>

<form method="get" action="<?= site_url('search') ?>" class="mb-3">
    <div class="input-group search-box">
        <input type="search" class="form-control" name="q" placeholder="Search every feed" aria-label="Search every feed" required>
        <button type="submit" class="btn btn-outline-secondary" aria-label="Search"><i aria-hidden="true" class="bi bi-search"></i><span class="d-none d-sm-inline ms-1">Search</span></button>
    </div>
</form>

<?php if ($feeds === []): ?>
    <div class="card">
        <div class="card-body text-center text-body-secondary py-5">
            <i aria-hidden="true" class="bi bi-rss fs-1 d-block mb-2"></i>
            <p class="mb-1">No public feed yet.</p>
            <?php if (function_exists('auth') && auth()->loggedIn() && auth()->user()->inGroup('admin')): ?>
                <a class="btn btn-primary btn-sm mt-2" href="<?= site_url('admin/feeds/create') ?>">Create the first feed</a>
            <?php else: ?>
                <p class="small mb-0">Feeds appear here once an administrator makes one public.</p>
            <?php endif ?>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Feed</th>
                        <th class="text-end">Packages</th>
                        <th>Last published</th>
                        <th>NuGet source</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($feeds as $feed): ?>
                    <tr>
                        <td>
                            <a class="fw-semibold" href="<?= site_url('browse/' . $feed['slug']) ?>"><?= esc($feed['name']) ?></a>
                            <?php if (! empty($feed['description'])): ?>
                                <div class="text-body-secondary small"><?= esc($feed['description']) ?></div>
                            <?php endif ?>
                        </td>
                        <td class="text-end"><?= fmt_int($feed['package_count']) ?></td>
                        <td class="text-nowrap"><?= fmt_time($feed['last_published_at'] ?? null, 'ago', 'Nothing yet') ?></td>
                        <td><?= view('web/feeds/_source', ['feed' => $feed, 'compact' => true]) ?></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
