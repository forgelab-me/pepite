<?php

/**
 * The NuGet source URL of a feed, with a copy button — the one thing a
 * consumer needs and that was shown nowhere. Shared by the public feed page
 * and the admin console.
 *
 * @var array<string, mixed> $feed
 * @var bool                 $compact Just the URL and its copy button (admin table)
 */
$compact ??= false;
$sourceUrl = site_url('feeds/' . $feed['slug'] . '/v3/index.json');
$isPrivate = $feed['visibility'] === 'private';
$sourceId  = 'src-' . (int) $feed['id'];
$command   = sprintf('dotnet nuget add source %s --name %s', $sourceUrl, $feed['slug'])
    . ($isPrivate ? ' --username any --password <API_KEY> --store-password-in-clear-text' : '');
?>
<?php if ($compact): ?>
    <div class="input-group input-group-sm mt-1" style="max-width: 26rem;">
        <input type="text" class="form-control font-monospace" id="<?= esc($sourceId) ?>" value="<?= esc($sourceUrl) ?>" readonly
               aria-label="NuGet source URL of <?= esc($feed['name']) ?>" onfocus="this.select()">
        <button type="button" class="btn btn-outline-secondary" title="Copy the NuGet source URL"
                onclick="navigator.clipboard.writeText(document.getElementById('<?= esc($sourceId, 'js') ?>').value)">
            <i class="bi bi-clipboard"></i>
        </button>
    </div>
<?php else: ?>
    <div class="card mb-3">
        <div class="card-body">
            <h2 class="h6">Use this feed in NuGet</h2>
            <p class="text-body-secondary mb-2">
                Add this URL as a package source in <code>nuget.config</code>, Visual Studio or Rider.
                <?php if ($isPrivate): ?>
                    This feed is private: authenticate with an API key as the password (any username).
                <?php endif ?>
            </p>
            <div class="input-group mb-2">
                <input type="text" class="form-control font-monospace" id="<?= esc($sourceId) ?>" value="<?= esc($sourceUrl) ?>" readonly
                       aria-label="NuGet source URL" onfocus="this.select()">
                <button type="button" class="btn btn-outline-secondary"
                        onclick="navigator.clipboard.writeText(document.getElementById('<?= esc($sourceId, 'js') ?>').value)">
                    <i class="bi bi-clipboard me-1"></i>Copy
                </button>
            </div>
            <pre class="mb-0 small"><code><?= esc($command) ?></code></pre>
        </div>
    </div>
<?php endif ?>
