# Pépite

[🇫🇷 Version française](README.fr.md)

[![Tests](https://github.com/forgelab-me/pepite/actions/workflows/tests.yml/badge.svg)](https://github.com/forgelab-me/pepite/actions/workflows/tests.yml)
[![Docker image](https://github.com/forgelab-me/pepite/actions/workflows/docker.yml/badge.svg)](https://github.com/forgelab-me/pepite/actions/workflows/docker.yml)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

A NuGet server (V3 protocol) in PHP / CodeIgniter 4. Existing self-hosted implementations
(BaGet, LiGet, NuGet.Server, ProGet) all require .NET and dedicated hosting — Pépite targets
the opposite case: a few-euros-a-month shared host, no Docker, no daemon, no SSH required.
A Docker image exists too, for anyone who'd rather use that.

- **Full V3 protocol** — service index, flat container, registration (V2 and SemVer 2), search,
  autocomplete. `dotnet restore`, `dotnet nuget push`, Visual Studio and Rider connect to it with
  no special configuration.
- **Multiple feeds**, public or private, each with its own accepted package identifiers
  (`packageType`) — enough to expose an application catalog separate from ordinary .NET
  libraries without running a second server.
- **Scoped API keys** — per feed, per identifier pattern (`Contoso.*`), with or without the
  right to create new identifiers. Ownership on first push.
- **Trusted Publishing** — a GitHub Actions or GitLab CI/CD job can push without ever holding a
  long-lived key, exchanging its own OIDC identity for a short-lived, narrowly scoped one at push
  time. The same mechanism npm, PyPI and nuget.org offer.
- **Delisting, never deletion** — a client already depending on a delisted version keeps
  restoring it normally; only its visibility in search changes.
- **Admin console** — feeds, API keys, browsing and moderating packages (delist / relist), all
  in the browser, no command line needed.
- **Web installer** — checks PHP requirements, takes the database connection, migrates, creates
  the first administrator account, locks itself after use.
- **Self-update** ([`ci4-updater`](https://github.com/forgelab-me/ci4-updater)) — the
  `/admin/updates` panel checks, downloads, diffs and applies releases, with automatic backup
  and migrations. The mechanism this project was built around in the first place: a shared host
  with no SSH.

## Docker

```bash
curl -O https://raw.githubusercontent.com/forgelab-me/pepite/main/compose.yaml
curl -o .env https://raw.githubusercontent.com/forgelab-me/pepite/main/.env.example
# edit .env, then:
docker compose up -d
```

Server plus MariaDB, from `ghcr.io/forgelab-me/pepite` (amd64 and arm64). The container waits
for the database, migrates, and creates or re-syncs the admin account on every start — all of
it idempotent.

Self-update is effectively disabled in this mode: updating means pulling a new image
(`docker compose pull && docker compose up -d`), not clicking through the `/admin/updates`
panel, which would write to a filesystem discarded on the next deploy.

Full guide — configuration, backups, reverse proxy: **[docs/docker.md](docs/docker.md)**.

## Install from source

The application lives in `src/`; the repository root holds packaging and documentation. Every
command below runs from `src/`.

### Requirements

- PHP **8.2+** with `intl`, `mbstring`, `zip`, `dom`
- SQLite (development) or MySQL / MariaDB (production)
- HTTPS in production — the .NET SDK refuses HTTP sources

### Development

```bash
git clone https://github.com/forgelab-me/pepite.git
cd pepite/src
composer install
cp env .env          # then set CI_ENVIRONMENT, app.baseURL and the database
php spark migrate --all
php spark db:seed DevAdminSeeder
php spark serve
```

The development administrator is created as `admin@pepite.test` / `pepite-dev-2026`, or the
values of the `PEPITE_DEV_ADMIN_EMAIL` and `PEPITE_DEV_ADMIN_PASSWORD` environment variables.
This account only exists in development (`DevAdminSeeder` refuses to run in production): in
production it's the web installer, or `AdminUserSeeder` for the Docker image, that creates the
first account.

### Checks

```bash
composer test
```

```bash
composer cs
```

`composer cs:fix` applies style fixes. The standard is CodeIgniter 4's own.

Development runs on SQLite and production on MySQL/MariaDB; the two engines disagree on
something that matters (the collation of `version_sort_key`), so CI runs the suite on both —
see [`tools/test-mysql.sh`](tools/test-mysql.sh) to reproduce that locally.

## Landmarks

| Path | Role |
|---|---|
| `src/app/Libraries/Version/` | NuGet versions and ranges, sort key |
| `src/app/Libraries/Package/` | Reading `.nupkg`, parsing `.nuspec` |
| `src/app/Libraries/Http/` | Streaming multipart `PUT` parsing |
| `src/app/Controllers/V3/` | The NuGet V3 protocol |
| `src/app/Controllers/Api/` | Publishing, delisting |
| `src/app/Controllers/Admin/` | Admin console — feeds, keys, packages |
| `src/app/Controllers/Account/` | Self-service — keys, owned packages (any logged-in user) |
| `src/writable/storage/` | Package blobs, outside the web root |

Classes under `Libraries/Version`, `Libraries/Package` and `Libraries/Http` call none of
`service()`, `config()`, `db_connect()` or `request()`: they're ordinary PHP classes, built by
their constructor and tested without booting the framework.

The protocol's routes live under `/feeds/{slug}/…` and never inherit the session or CSRF
filters: a command-line client has neither a cookie nor a token.

## Deploying on shared hosting (OVH and equivalents)

1. Build a release: `php spark update:manifest` (from `src/`). The resulting ZIP includes
   `vendor/` — there is no Composer on shared hosting.
2. Unzip at the account root, with the **web root pointed at `public/`**.
3. Open `https://yourdomain/install`: it checks PHP extensions, takes the database connection,
   runs migrations, creates the administrator account and writes `.env`. It then locks itself
   (`writable/install.lock`).
4. `public/.user.ini` raises the default upload limits; some hosts take a few minutes to pick
   it up.
5. Later updates: the `/admin/updates` panel, or `php spark updater:check` / `updater:apply` over
   SSH. Either way, the server holds itself in maintenance for exactly as long as the release is
   writing — every client, NuGet or browser, gets a clean `503` instead of hitting files
   mid-replacement — and comes back out on its own. Nothing to toggle by hand.

`writable/` and `.env` must be writable by PHP. `writable/storage/` (the package blobs) must
stay outside the web root.

**If a CDN/WAF (Cloudflare in particular) sits in front of the instance**: its bot protections
often block `curl`, `dotnet` and `nuget.exe` while a browser passes through — even on a plain
`GET`. Quick check once deployed:

```bash
curl -i https://yourdomain/feeds/default/v3/index.json
```

A generic `403` (not Pépite's own JSON response) while the same URL works in a browser means
the CDN is blocking non-browser clients. On Cloudflare: **Security → WAF → Custom rules**, rule
`URI Path contains /feeds/` → **Skip**: Bot Fight Mode, Super Bot Fight Mode, Security Level,
Browser Integrity Check.

## Trusted Publishing

A GitHub Actions or GitLab CI/CD job can push packages with no API key stored in the repo's
settings at all — it exchanges its own OIDC identity token for a scoped, 15-minute NuGet key at
push time, optionally pinned to one specific workflow file. Set it up from a feed's **Publishers**
page in the admin console, which shows the exact YAML to paste for whichever provider is enabled.
Full guide, including how a *protected* environment can put a human approval between a push and a
publish: **[docs/trusted-publishing.md](docs/trusted-publishing.md)**.

## Feeds

A feed is an independent NuGet package source: its own catalog, visibility and publishing rules
on the same server. Create and manage them from `/admin/feeds` (or `php spark pepite:feed`).

- **Source URL** — `https://your-host/feeds/{slug}/v3/index.json`. It is shown, with a Copy
  button and the `dotnet nuget add source` command, on the feed's public page, its settings page
  and the admin feed list. The slug is chosen at creation and can't be changed, since it is part
  of that URL.
- **Private** — reading requires an API key with the `packages.read` scope, sent as the HTTP
  Basic password (the username is ignored). A private feed is also hidden from the public site:
  it isn't listed and its `/browse/{slug}` pages return 404. Unchecked, anyone can read, search
  and browse the feed.
- **Refuse new identifiers** — only packages already in the feed can receive new versions. It
  also removes the feed from the self-service key form (see below).
- **Accepted package types** — empty accepts everything; otherwise a comma-separated list
  matched against the `packageType` declared in a package's `.nuspec` (`Dependency`, the
  default, `DotnetTool`, `Template`, or any custom name such as `Application`).
- **Atom feed** — `/browse/{slug}/recent.atom` lists the latest versions published in a public
  feed, for a feed reader.

```bash
dotnet nuget add source https://your-host/feeds/default/v3/index.json --name default
# private feed:
dotnet nuget add source https://your-host/feeds/internal/v3/index.json --name internal \
  --username any --password <API_KEY> --store-password-in-clear-text
```

Deleting a feed removes all its packages and files, and revokes the API keys restricted only to
that feed.

## Third-party contributors (self-service)

Registration is open by default (`Config\Auth::$allowRegistration`) — any account can push its
own packages without an admin issuing a key for them by hand. At `/account/keys`, a logged-in
user issues a key scoped to exactly one feed, picked from those that are both **public** and
accept new packages (`allow_new_packages`). A feed that doesn't allow new packages has no
self-service path to ownership at all — not through this form, not any other way — so it never
appears in the list. `/account` ("My account") lists every package the current user owns, across
every feed; a package is owned from its first push. After issuing a key, the page shows it once
with the `dotnet nuget push` command for that feed.

A self-service key never carries the `packages.read` scope, on purpose: it can push and delist,
nothing more. See the Security section below for why.

**E-mail verification is off by default** (`Config\Auth::$actions['register']` is `null`) —
Pépite ships with no mail transport configured (`Config\Email`), and forcing verification on
would silently strand every registration on a deployment with none (Docker, most local setups,
some shared hosts) — the account sits pending activation, the confirmation e-mail never arrives.
Once `Config\Email` points at a transport you've verified actually delivers, require it:

```php
public array $actions = [
    'register' => \CodeIgniter\Shield\Authentication\Actions\EmailActivator::class,
];
```

Registration and login are already rate-limited regardless (Shield's `AuthRates` filter, 10
requests/minute/IP) — nothing extra to configure for that.

## Permanently deleting a package

Unlisting hides a version from search and restore, but never deletes it — anything already
depending on it keeps working, by design. That guarantee is deliberately breakable for the one
case it can't hold: a published file that should never have been public at all (a leaked secret,
personal data, malware). Two equivalent ways to remove a package or one of its versions —
database rows and the stored file alike, irreversibly:

- `php spark pepite:purge <feed-slug> <package-id> [version] [--yes]` — prints exactly what will
  be deleted first, then requires typing the package id back to confirm.
- From a package's page in the admin console, for a **superadmin** only (see below) — the same
  typed-confirmation requirement, in the browser.

Neither is reachable by a plain `admin` account. Bootstrap a superadmin from the shell (there is
no console UI for this — it would itself need to be superadmin-gated, which doesn't help for the
very first one):

```bash
php spark shield:user addgroup <email> admin
php spark shield:user addgroup <email> superadmin
```

Both group memberships are required — the admin console's own route filter already demands plain
`admin`, and the delete actions additionally check `superadmin` on top of that.

## Security

- The admin console (`/admin/*`) is authenticated via
  [`codeigniter4/shield`](https://github.com/codeigniter4/shield) — only trusted accounts
  should have access, since creating an API key or a feed grants access to publishing.
- An unrestricted API key (no `feed_api_key_rules` row) can publish to any feed that allows new
  identifiers. Restrict a key to a feed and an identifier pattern (`Contoso.*`) as soon as it
  leaves strictly personal use. A key *with* a restriction is also confined to reading only the
  feed(s) it names — `App\Filters\FeedRead` consults the same rules for a private feed's reads,
  not just `PublishAuthorizer` for pushes.
- Self-service keys (`/account/keys`) are scope-limited by construction — `packages.push` and
  `packages.unlist` only, one feed, never `packages.read` — since self-service carries none of
  the implicit vetting an admin issuing a key by hand already does.
- `.env` is excluded from the repository — never commit real secrets there. Only `env` (the
  CI4 template) is tracked.
- The release-signing private key (`php spark updater:keygen`) must **never** leave the machine
  that builds releases; only its public half goes into `Config\Updater::$publicKeys`.

## Changelog

See [CHANGELOG.md](CHANGELOG.md) — written for whoever runs this server, including what to do
when upgrading.

## License

MIT — see [LICENSE](LICENSE).

NuGet is a trademark of the .NET Foundation. Pépite is an independent project, not affiliated
with Microsoft or the .NET Foundation.
