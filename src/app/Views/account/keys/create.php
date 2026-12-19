<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>New key<?= $this->endSection() ?>
<?= $this->section('content') ?>

<a class="d-inline-block mb-3 text-body-secondary text-decoration-none" href="<?= site_url('account/keys') ?>">&larr; My API keys</a>
<h1 class="h3">New API key</h1>
<p class="text-body-secondary">
    Scoped to push and delist your own packages on one feed. Need to push to
    another feed too? Issue a separate key for it. The key cannot read private
    feeds. The first push of a new package identifier makes you its owner.
</p>

<?= ui_summary($errors) ?>

<?php if ($feeds === []): ?>
    <p class="text-body-secondary">No feed currently accepts new packages from outside contributors.</p>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <form method="post" action="<?= site_url('account/keys') ?>">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label" for="name">Key name</label>
                    <input class="form-control" type="text" id="name" name="name" value="<?= ui_value('name') ?>" placeholder="My CI pipeline" autocomplete="off" aria-describedby="name-help">
                    <div class="form-text" id="name-help">A label to recognise the key later, e.g. where it is used.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="feed">Feed</label>
                    <select class="form-select<?= ui_invalid($errors, 'feed') ?>" id="feed" name="feed" required<?= ui_aria($errors, 'feed', 'feed-help') ?>>
                        <?php foreach ($feeds as $feed): ?>
                            <option value="<?= esc($feed['slug']) ?>"<?= ui_selected('feed', $feed['slug']) ?>><?= esc($feed['name']) ?></option>
                        <?php endforeach ?>
                    </select>
                    <?= ui_error($errors, 'feed') ?>
                    <div class="form-text" id="feed-help">Only public feeds that accept new packages are listed.</div>
                </div>

                <button type="submit" class="btn btn-primary">Issue</button>
            </form>
        </div>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
