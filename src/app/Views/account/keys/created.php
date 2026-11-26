<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Key issued<?= $this->endSection() ?>
<?= $this->section('content') ?>

<h1 class="h3">Key issued</h1>

<div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
    <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
    <div>Copy it now: it will never be shown again — only its hash is kept.</div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="input-group">
            <input type="text" class="form-control font-monospace" id="issued-key" value="<?= esc($token) ?>" readonly
                   aria-label="API key" onfocus="this.select()">
            <button type="button" class="btn btn-outline-secondary"
                    onclick="navigator.clipboard.writeText(document.getElementById('issued-key').value)">
                <i class="bi bi-clipboard me-1"></i>Copy
            </button>
        </div>
    </div>
</div>

<?php if (isset($feed)): ?>
    <?php $sourceUrl = site_url('feeds/' . $feed['slug'] . '/v3/index.json'); ?>
    <div class="card mb-3">
        <div class="card-body">
            <h2 class="h6">Push with it</h2>
            <p class="text-body-secondary mb-2">This key works on <strong><?= esc($feed['name']) ?></strong> only.</p>
            <pre class="mb-0 small"><code>dotnet nuget push MyPackage.1.0.0.nupkg -s <?= esc($sourceUrl) ?> -k &lt;your key&gt;</code></pre>
        </div>
    </div>
<?php endif ?>

<a class="d-inline-block text-decoration-none" href="<?= site_url('account/keys') ?>">&larr; My API keys</a>

<?= $this->endSection() ?>
