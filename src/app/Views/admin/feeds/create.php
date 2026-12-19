<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>New feed — Admin<?= $this->endSection() ?>
<?= $this->section('content') ?>

<a class="d-inline-block mb-3 text-body-secondary text-decoration-none" href="<?= site_url('admin/feeds') ?>">&larr; Feeds</a>
<h1 class="h3">New feed</h1>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger" role="alert"><?php foreach ($errors as $error): ?><p class="mb-0"><?= esc($error) ?></p><?php endforeach ?></div>
<?php endif ?>

<div class="card">
    <div class="card-body">
        <form method="post" action="<?= site_url('admin/feeds') ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label" for="slug">Slug</label>
                <input class="form-control" type="text" id="slug" name="slug" required pattern="[A-Za-z0-9_\-]{2,64}">
                <div class="form-text">
                    Used in the feed's URLs (<code>/feeds/<em>slug</em>/v3/index.json</code>) and <strong>cannot be changed later</strong>.
                    Letters, digits, <code>-</code> and <code>_</code>.
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" type="text" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="2"></textarea>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="private" name="private" value="1">
                <label class="form-check-label" for="private">Private</label>
                <div class="form-text">
                    Reading requires an API key with read access (HTTP Basic, key as password). A private feed is
                    not listed or browsable on the public site: its web pages return 404.
                    Unchecked = anyone can read, search and browse it.
                </div>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="no_new_packages" name="no_new_packages" value="1">
                <label class="form-check-label" for="no_new_packages">Refuse new identifiers</label>
                <div class="form-text">
                    Only packages already in the feed can receive new versions; a push with an unknown package id is
                    rejected. It also removes the feed from the self-service key form, since contributors could never
                    claim a package here.
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="package_types">Accepted package types</label>
                <input class="form-control" type="text" id="package_types" name="package_types" placeholder="all types">
                <div class="form-text">
                    Comma-separated; empty = all. Matches the <code>packageType</code> declared in a package's
                    <code>.nuspec</code>: the standard ones are <code>Dependency</code> (an ordinary library, the default),
                    <code>DotnetTool</code> and <code>Template</code>; any custom name works, e.g. <code>Application</code>
                    to keep applications apart from libraries.
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Create</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
