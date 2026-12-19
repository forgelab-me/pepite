<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Edit <?= esc($feed['name']) ?> — Admin<?= $this->endSection() ?>
<?= $this->section('content') ?>

<a class="d-inline-block mb-3 text-body-secondary text-decoration-none" href="<?= site_url('admin/feeds') ?>">&larr; Feeds</a>
<h1 class="h3">Edit &laquo;<?= esc($feed['name']) ?>&raquo;</h1>
<p class="text-body-secondary">Slug <code><?= esc($feed['slug']) ?></code> — not editable, it's used in the feed's URLs.</p>

<?= ui_summary($errors) ?>

<?php
$types = $feed['allowed_package_types'] ? implode(', ', json_decode($feed['allowed_package_types'], true)) : '';
?>

<?= view('web/feeds/_source', ['feed' => $feed]) ?>

<div class="card">
    <div class="card-body">
        <form method="post" action="<?= site_url('admin/feeds/' . $feed['id']) ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label" for="name">Name</label>
                <input class="form-control<?= ui_invalid($errors, 'name') ?>" type="text" id="name" name="name" value="<?= ui_value('name', $feed['name']) ?>" required autocomplete="off"<?= ui_aria($errors, 'name') ?>>
                <?= ui_error($errors, 'name') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="2"><?= esc(service('request')->getPost('description') ?? ($feed['description'] ?? '')) ?></textarea>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="private" name="private" value="1"
                       <?= ui_checked('private', $feed['visibility'] === 'private') ?>>
                <label class="form-check-label" for="private">Private</label>
                <div class="form-text">
                    Reading requires an API key with read access (HTTP Basic, key as password). A private feed is
                    not listed or browsable on the public site: its web pages return 404.
                    Unchecked = anyone can read, search and browse it.
                </div>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="no_new_packages" name="no_new_packages" value="1"
                       <?= ui_checked('no_new_packages', ! $feed['allow_new_packages']) ?>>
                <label class="form-check-label" for="no_new_packages">Refuse new identifiers</label>
                <div class="form-text">
                    Only packages already in the feed can receive new versions; a push with an unknown package id is
                    rejected. It also removes the feed from the self-service key form, since contributors could never
                    claim a package here.
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="package_types">Accepted package types</label>
                <input class="form-control" type="text" id="package_types" name="package_types" value="<?= ui_value('package_types', $types) ?>" placeholder="all types" autocomplete="off" autocapitalize="off" spellcheck="false">
                <div class="form-text">
                    Comma-separated; empty = all. Matches the <code>packageType</code> declared in a package's
                    <code>.nuspec</code>: the standard ones are <code>Dependency</code> (an ordinary library, the default),
                    <code>DotnetTool</code> and <code>Template</code>; any custom name works, e.g. <code>Application</code>
                    to keep applications apart from libraries.
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
