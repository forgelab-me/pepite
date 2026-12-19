# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

Entries are written for whoever runs this server: what changed, and what you
have to do when upgrading. When cutting a release, copy the section for that
version into the update panel — `php spark update:manifest` embeds it in the
release, and connected instances see it on `/admin/updates`.

## [Unreleased]

## [1.14.0] - 2026-12-19

### Security

- **Logging out is now a POST behind CSRF, not a link.** `GET /logout` ended
  the session, so any page able to load an image or a URL could sign a
  logged-in user out. The navbar's "Log out" is now a button in a form; an
  old `/logout` link or bookmark just lands on the home page without signing
  anyone out.

### Changed

- **Form errors are attached to their field.** A failed submit now opens with a
  summary that takes focus and links each problem to its field, the field is
  marked invalid and described by its message, and what you typed is kept
  (the admin, feed, key, publisher and installer forms used to come back
  empty). Fields also carry the right `autocomplete`, `autocapitalize` and
  `inputmode` hints, so a browser no longer offers your own login when you
  create someone else's account, or fills the installer's database password
  with a saved one.
- **The feeds home page tells you what is in each feed**: package count, last
  published, and the NuGet source URL with a Copy button, instead of a name and
  a description. With no public feed, an administrator gets a "Create the first
  feed" button.
- **On a package page, Install is the main action.** The Copy buttons of the
  install commands are now the one filled button; "Download the .nupkg" moved
  below them as a secondary option, and a line points to the feed's source URL.
- **The update panel** has a proper page heading, uses classes instead of inline
  styles, announces which migration filter is active, and builds its form
  addresses from the site URL, so it also works when Pépite is not served from
  the root of its domain.
- **Dates, counts and sizes are formatted for people.** "Last used" shows
  "5 minutes ago", "yesterday" or the date ("7 Aug 2026") from a week on,
  instead of `2026-08-07 17:33:30`; hovering shows the exact moment. Counts get
  thousands separators and singular/plural wording ("1 download", "1,234
  downloads"), numeric columns are right-aligned with equal-width digits, file
  sizes use one format everywhere (including `GB`), yes/no cells read "Yes" and
  a muted "No", and a package card with more than five tags shows "+N more".
  The audit log keeps its exact timestamps and its header now says the
  timezone.
- **Text and buttons now meet WCAG AA contrast (4.5:1) in the light and dark
  themes.** White text on the dark-theme buttons and badges was 2.1:1 to 3.3:1,
  and the gold links and buttons of the light theme were 3.7:1 to 3.9:1.
  Buttons and badges now use a deeper gold with white text by day and a
  brighter one with dark text at night.
- **The dark theme keeps the gold accent** instead of switching to blue, and
  *warning* (prerelease badge, unrestricted keys, cautions) is orange in both
  themes so it no longer looks like the accent.

- **The navbar shows where you are.** The current section is highlighted and
  announced to screen readers, and a "Skip to content" link appears on the
  first Tab.
- **A single "Admin" menu in the navbar.** Manage feeds, API keys, Admins,
  Audit and Updates move into one drop-down, so an administrator sees five
  entries instead of nine. The menu works from the keyboard (arrows,
  Escape) and lights up whenever you are on an admin page. The "← Admin" link
  at the top of those pages, which only led to the Updates page, is gone.
- **Sorting a package list no longer reloads the page by itself.** Pick the
  order, then press *Search*: changing a select with the keyboard used to
  submit it on every arrow press. The search button now says "Search" instead
  of showing only a magnifier.

- **One confirmation dialog for every destructive action.** Deleting a feed
  used a browser prompt, revoking a key or removing an admin used a browser
  confirm box, and deleting a package version or a package used a typed field
  inside the page. All of them, and the update panel's actions (apply, clear
  cache, migrate, restore, delete a backup), now open the same dialog. Cancel
  has the focus, Escape closes it, and where the name has to be retyped (feed,
  package, version) the confirm button stays disabled until it matches. The
  per-version *Delete* button in the package list no longer carries a text
  field on every row.
- **One Copy button everywhere**, with the same feedback: the icon turns into
  a check and a screen reader announces "Copied to clipboard". It also works
  when Pépite is served over plain HTTP, where the browser's clipboard API is
  unavailable; if copying is refused, the text is selected and the button says
  "Press Ctrl+C". The newly issued API key, which is shown only once, used to
  fail silently in that case.
- **Bigger touch targets.** On touch screens the small buttons of the tables
  (Copy, Manage, Delist, Revoke…) are at least 44 px; mouse layouts are
  unchanged. Buttons next to each other in a table row are now spaced apart.
- Copy and confirmation now live in `public/js/pepite.js` instead of inline
  `onclick`/`onsubmit` handlers, one step toward a Content-Security-Policy
  (the installer and the update panel still carry inline scripts).

### Fixed

- The installer showed the MySQL fields (host, port, user, password) even when
  SQLite was selected, whenever the form came back after an error. It now
  follows the chosen engine from the first paint, and no longer relies on an
  inline handler.
- Icon-only controls (search, copy, the hamburger menu, "public page" links)
  had no accessible name, decorative icons were read aloud, the install tabs
  lacked their ARIA roles, and form error boxes were not announced. All fixed.
- Scrollbars, native dropdowns and form controls now follow the dark theme
  everywhere, not only inside cards.
- Buttons turned Bootstrap blue on hover, focus and press, and the installer's
  buttons were blue from the start. Every button state, the focus rings and the
  checkbox tick now follow the palette, the installer pages included.
- The grey outline buttons (Copy, Manage, Delist…) were hard to read on the
  dark theme, and the hamburger icon was invisible on the dark navbar.

### Upgrading

Nothing to migrate, no setting to change. The one thing that behaves
differently: `GET /logout` no longer ends the session. A script or bookmark
that used it to sign out must send a `POST` to `/logout` with a CSRF token.

## [1.13.0] - 2026-11-26

Clearer feeds and "My account". The concept of a feed was hard to read from the
interface: nowhere to find the URL to add to NuGet, settings with no
explanation, and API-key lists that hid which feed a key reaches. This release
changes the interface only: no change to the NuGet protocol, no database
migration, and no new dependency.

### Added

- **The NuGet source URL of a feed, ready to copy.** Shown on a feed's public
  page, on its settings page and in the admin feed list, with a Copy button and
  the `dotnet nuget add source` command. For a private feed the command carries
  the `--password <API_KEY>` part and the page says how to authenticate.
- **Help under every feed setting** (create and edit forms): what the slug is
  and that it cannot be changed, what *Private* implies (the feed is also
  hidden from the public site), what *Refuse new identifiers* implies (it also
  removes the feed from the self-service key form), and what the accepted
  package types are (`Dependency`, `DotnetTool`, `Template`, or a custom name).
- **Self-service key page.** A permissions column (push, delist, read), and a
  key issued by an admin without a feed restriction now reads "All feeds"
  instead of "unknown feed".
- **After issuing a key**, a warning that it will not be shown again, a Copy
  button, and the ready-to-run `dotnet nuget push` command for the feed it was
  issued for.
- **My account** shows who is signed in and, when empty, the steps to push a
  first package. A package's page links to its public page.

### Changed

- **Admin API keys list shows the feed each key is restricted to**, not just
  its identifier pattern. A key with no restriction at all is now labelled
  "Unrestricted — all feeds" rather than "none", which read as harmless when it
  is the broadest case.
- Navigation and labels: "Admin feeds" is now "Manage feeds", the feed's Atom
  link is labelled "Atom: recent versions", *Edit* is now *Settings* in the
  admin feed list, and the "My packages" page is titled "My account".
- The confirmation prompt for deleting a feed now says it also revokes the API
  keys restricted only to that feed (it already did).

## [1.12.6] - 2026-11-19

Dependency update, no change to the application itself. This release ships
`vendor/`, so the update panel will offer it as a required step.

### Changed

- **CodeIgniter 4.7.4 → 4.7.6.**
- `firebase/php-jwt` 7.2.1 → 7.2.2 (verification of Trusted Publishing
  tokens), `league/commonmark` 2.10.3 → 2.10.7 (README rendering),
  `nette/schema` 1.3.6 → 1.4.0, `nette/utils` 4.1.5 → 4.1.6 and
  `symfony/deprecation-contracts` 3.7.1 → 3.8.1.
- Development tools only, not shipped: PHPUnit 10.5.67, PHP-CS-Fixer 3.95.32
  and the Symfony components they use.

None of these bring a database migration.

## [1.12.5] - 2026-10-09

Third batch from the security and architecture review: one place for API
keys, an audit log, and a few fixes the refactor turned up.

### Added

- **Audit log** (`/admin/audit`, admin only). Records who did what, when and
  from where: API keys issued, changed, revoked or minted by Trusted
  Publishing; packages and versions deleted, delisted or relisted; feeds
  created, edited or deleted; admins added or demoted; trusted publishers
  added or removed. Entries come from the web console, the NuGet API and the
  CLI. It is append-only and read-only in the UI, and a failure to write an
  entry never fails the action itself. **Run `php spark migrate --all`**
  (or let the updater do it) to create the table.

### Security

- **A key could end up unrestricted if saving its restriction failed.** A key
  is a token plus a rule row, and a token with no rule can push anywhere.
  Creating, changing and revoking keys is now a single transaction in one
  place (`ApiKeyIssuer`), used by the admin console, self-service keys, the
  CLI and Trusted Publishing. CodeIgniter does not throw on a failed query
  inside a transaction, so this also checks the transaction's status instead
  of committing the half that worked.
- **Deleting a package could remove its files after the database refused the
  delete.** The purge now stops and keeps the files when the rows were not
  removed.

### Fixed

- **An update that upgrades a dependency could leave the database on the old
  schema.** The updater only ran the application's own migrations, so a new
  Shield version with a new column installed fine and failed on first use.
  `forgelab-me/ci4-updater` is now `^2.18`: when a release's `vendor/` brings
  migrations, the update lists them, writes the files, keeps the site in
  maintenance and runs `migrate --all` in a fresh process, from the panel's
  *Run migrations* button or `php spark updater:finalize`.
- **The first account created by the installer, the Docker seeder and the
  dev seeder is also `superadmin`**, so package deletion from the console is
  available without a manual `shield:user` step. Existing accounts are left
  as they are.
- Stale comments about the superadmin check, and a French 404 message on the
  public pages.

### Not in this release

Explicit "unrestricted" key marker, `proxyIPs` documentation, ban and user
management UI, quotas and reserved prefixes, extra indexes, purge tombstones.

## [1.12.4] - 2026-10-09

Second batch from the security and architecture review: hardening of what an
uploader controls and of the HTTP surface.

### Security

- **Two concurrent pushes of the same new version could destroy each
  other's files.** Both wrote into one shared directory, so one could
  overwrite the other's bytes — leaving a stored archive that no longer
  matched the hash recorded for it — and the loser, cleaning up after its
  failed database insert, deleted the winner's directory outright, leaving a
  committed version pointing at nothing. A push is now built in a private
  staging directory and moved into place with one atomic `rename()`; exactly
  one push owns the destination, the other answers `409`, and only the owner
  ever removes it. A directory standing at the destination with no row
  behind it is a push in flight, or the leftover of one that died — so it is
  respected for ten minutes and cleared after that, which means a crashed
  push can't block a version forever.
- **Unlisting, relisting and symbol upload now honour the key's reach.**
  They asked "do you own it" but never "may this key touch it", so a key
  restricted to one feed or identifier pattern could still delist its
  owner's packages everywhere else. They now go through the same
  `PublishAuthorizer` check as a push.
- **Search no longer treats `%` and `_` as wildcards.** The terms were
  escaped, but the raw SQL fragment carried no `ESCAPE` clause, so the
  escaping did nothing: a search for `pepite_fixtures` matched
  `Pepite.Fixtures.*` and a bare `%` matched every package. The number and
  length of search terms is also capped (6 terms of 64 characters) — each
  one is three `LIKE '%…%'` scans on an endpoint anyone can call.
- **Uploads are bounded in more than bytes.** A push carries at most 16
  multipart parts and a package at most 20 000 archive entries; the central
  directory was read fully into memory before anything else looked at it,
  so a few MB of zip could declare millions of empty entries. Nuspec fields
  longer than their database column (title, copyright, license, repository
  fields, dependency ids and ranges, the version itself) are refused with
  the field named, instead of failing as a `500` on MySQL in strict mode,
  being silently truncated in non-strict mode, and passing untouched on
  SQLite.
- **Pages carry `X-Frame-Options`, `X-Content-Type-Options` and
  `Referrer-Policy`** (CodeIgniter's `secureheaders` filter, enabled
  globally), so the admin forms can no longer be framed by another site.
  There is still no `Content-Security-Policy` on HTML pages: the views carry
  inline scripts and `onsubmit` handlers, so a policy that protects anything
  needs nonces across all of them first.
- **Session and CSRF cookies are marked `Secure` whenever the base URL is
  `https://`.** Plain-HTTP setups (local development) are untouched —
  `Secure` there would make the browser drop the cookie.

### Upgrading

Nothing to migrate. Behaviour that changes on purpose:

- A push whose nuspec has a field longer than its column is now a `400`
  naming the field.
- A version directory left on disk with no database row (a database restored
  from an older backup, say) blocks a push of that version with a `409` for
  ten minutes, then is cleared. Files from a push that died mid-way can also
  leave a `.incoming-*` directory under `packages/{feedId}/`; they are
  harmless and safe to delete.

## [1.12.3] - 2026-10-09

First batch from a security and architecture review of the whole app, now
that registration is open to third parties.

### Security

- **Docker: the web installer is now locked from the first start.** The
  image ships no `.env`, so the installer's "can I write `.env`" check
  reduced to "is the app directory writable" — which the base image can
  satisfy — and nothing in the Docker path ever wrote
  `writable/install.lock`. An open `/install` lets a stranger run the
  installer against their own database and admin account and take the
  instance over. The entrypoint now writes the lock (the installer is for
  hosts with no shell; here the environment and the entrypoint do its
  job), and the Docker smoke test asserts `/install` answers 403.
- **Package files are now served as untrusted content.** Icons, nuspecs and
  readmes come out of `/feeds/*/v3/flatcontainer/…` on the same origin as
  the admin console, and a package's author controls their bytes: an SVG
  icon with a `<script>`, or XHTML in the nuspec, would have run with an
  admin's session if one opened that URL. Every flat-container response now
  carries `X-Content-Type-Options: nosniff` and
  `Content-Security-Policy: default-src 'none'; sandbox`, and a stored
  `.svg` is served as an opaque download instead of `image/svg+xml`
  (NuGet itself only accepts png and jpeg icons). NuGet clients read none
  of this.
- **`javascript:` and other non-web URLs in package metadata are dropped.**
  `projectUrl`, `licenseUrl`, `repositoryUrl` and `iconUrl` were rendered as
  links after `esc()`, which keeps a value inside its attribute but says
  nothing about its scheme. Only `http(s)` URLs are kept at publish time,
  and versions already stored are filtered again when their page renders.
  A `repository url` such as `git@github.com:…` is no longer shown — it was
  never a working link.
- **A nuspec with a DOCTYPE is refused.** No real nuspec has one, and an
  internal one is the only way left to define entities (nested ones expand
  exponentially when read).
- **A banned account's API keys kept working.** Shield checks a ban in
  `attempt()`, but the push and private-feed
  filters validate keys with `check()`, which never looks at the owner.
  Both filters now refuse a banned account's key with a 403.
- **Deleting a feed no longer turns the keys scoped to it into unrestricted
  ones.** A key's restriction *is* its `feed_api_key_rules` rows, a key with
  none is unrestricted, and those rows cascade away with the feed — so a
  self-service key confined to a deleted feed could suddenly create
  packages on any feed that allows it, and a feed-scoped read key could
  read every private feed. Keys whose rules all pointed at the deleted feed
  are now revoked with it; a key that also reaches another feed keeps that
  restriction. Deleting a feed also now requires typing its slug, like
  deleting a package.

### Upgrading

Nothing to migrate. Two behaviors change on purpose: deleting a feed asks
for its slug (a script posting to `admin/feeds/{id}/delete` must now send
`confirm=<slug>`), and keys confined to a feed disappear with it. A Docker
instance already running keeps working; the lock appears the first time
it starts on the new image — until then, `/install` is as exposed as before.

There is no way to tell from the outside whether an unlocked instance was
already taken over before this release. On a Docker deployment that has been
reachable from the internet, check `/admin/users` for admin accounts you
did not create.

## [1.12.2] - 2026-09-03

### Changed

- **A real favicon**, replacing CodeIgniter's stock default — a bold "P"
  monogram, white on the site's own amber accent, built as a genuine
  multi-resolution `.ico` (16×16 + 32×32) with no image library involved
  (none is available in this environment). Also given an explicit
  `<link rel="icon">` in the layout rather than relying solely on the
  `/favicon.ico` browser convention.

### Upgrading

Nothing to migrate.

## [1.12.1] - 2026-09-03

### Fixed

- The per-version Delist/Delete controls on a package's admin page stacked
  on top of each other — the Delist/Relist `<form>` had no display class,
  so it fell back to block-level and pushed the delete form onto its own
  line. The confirm field's placeholder also gave no hint what to type;
  it now shows the package identifier itself, same as the danger zone's
  own confirm field already did.

### Upgrading

Nothing to migrate.

## [1.12.0] - 2026-09-03

### Added

- **Permanently deleting a package or version from the admin console**, at
  a package's own page — the UI counterpart to `php spark pepite:purge`.
  Requires typing the package identifier back to confirm, same rigor as
  the CLI's own prompt (checked server-side, not just a disabled button).
  The actual mutation moved into a new, shared `App\Libraries\PackagePurger`
  (registered as `service('packagePurger')`) so the CLI and the console
  action can't drift apart.
- **A real `superadmin` tier**, for the first time. Every other admin
  action still only needs `admin`; the two new delete actions need
  `superadmin` too, checked in the controller rather than as a second
  route filter — see the code comment on
  `Admin\Packages::requireSuperadmin()` for why stacking
  `group:admin`/`group:superadmin` as separate route filters would
  silently require *both* memberships rather than expressing "admin, and
  superadmin for this one." No console UI to promote someone — bootstrap
  from the shell (`php spark shield:user addgroup <email> admin` then
  `... addgroup <email> superadmin`, both required); see the README's new
  "Permanently deleting a package" section.
- **Self-service delist/relist**, at `/account/packages/{id}` — an owner
  can now hide or restore one of their own versions from the console, not
  just via `dotnet nuget delete` with a self-service API key (which
  already worked — `PackagePublish::unlist()`/`relist()` already checked
  ownership — there was simply no web UI for it). Mirrors
  `Admin\Packages`' own delist/relist almost exactly, scoped by ownership
  (`PackageOwnerModel::owns()`) instead of the admin group; a non-owner
  gets a 404, same as an unknown package. Deleting stays out of scope here
  — that's the superadmin-only console action above, not extended to
  self-service.
- "My packages" (`/account`) now links each row to this new management
  page, plus a small external-link icon to the public page when the feed
  is public.

### Upgrading

Nothing to migrate. No account is a superadmin by default — the delete UI
stays invisible and its routes refuse everyone, including existing admins,
until someone is deliberately promoted via the two-step CLI bootstrap
above.

## [1.11.1] - 2026-09-02

### Fixed

- **A private feed's read access was scope-only, not feed-scoped.**
  `App\Filters\FeedRead` authorized a Basic-auth read on a *private* feed
  purely on the presented key carrying the `packages.read` scope string —
  it never consulted `feed_api_key_rules`, so a key restricted to feed A
  (via the admin console or `pepite:key --feed`) could still read every
  *other* private feed on the instance too, since nothing about that scope
  said which feed it was meant for. Fixed the same way
  `PublishAuthorizer::authorizeKeyReach` already scopes pushes: a key with
  no row in `feed_api_key_rules` stays fully unrestricted (matching a plain
  nuget.org key), a key with one is now actually confined to the feed(s) it
  names.
- Documented self-service (README, README.fr): what it is, why a
  self-service key never carries `packages.read`, and how to turn on
  e-mail verification once a real mail transport is configured — off by
  default on purpose, since Pépite ships with none and forcing it on would
  silently strand registration on any deployment without one (Docker, most
  local setups, some shared hosts).

### Upgrading

If a key was deliberately restricted to one feed but you were relying on
it also reading a *different* private feed, that access is now closed —
re-issue the key without a restriction, or add a second
`feed_api_key_rules` row, if that access was actually wanted. Nothing else
to migrate; registration/login rate-limiting (Shield's `AuthRates`) and the
self-service key scopes were already in place before this release, only
documented now.

## [1.11.0] - 2026-09-01

### Added

- **Self-service API keys**, at `/account/keys` — any logged-in user can now
  issue their own key to push packages, instead of an admin creating one for
  them by e-mail. This is what makes registration (already open —
  `Config\Auth::$allowRegistration`) actually usable for third parties: until
  now a self-registered account could log in and do nothing package-related.
  A key is scoped to exactly one feed, chosen from those that are both
  public and accept new packages — a feed that doesn't already has no way
  for anyone to become an owner on it, self-service or otherwise, so it
  isn't offered.
- **"My packages"**, at `/account` — every package the current user owns,
  across every feed, reusing the existing first-push-claims-the-identifier
  rule and ownership checks (`PackageOwnerModel`, `PublishAuthorizer`) —
  neither changed. A package owned in a private feed shows without a link:
  the public package page 404s a private feed regardless of ownership, and
  a dead link is worse than none.
- The nav's "My account" link is now visible to any logged-in user; the
  admin-only links (feeds, keys, admins, updates) are now actually gated on
  the admin group rather than just "logged in", which stopped being the same
  thing the moment a self-registered account could exist.

### Upgrading

Nothing to migrate.

A deliberate scope decision worth knowing about: a self-service key never
carries the `packages.read` scope, only `packages.push` and
`packages.unlist`. `App\Filters\FeedRead` (which gates a *private* feed)
authorizes purely on that scope string, with no awareness of which feed a
key is meant to be restricted to — so a key that had it could read every
private feed on the instance, not just the one it was issued for. An
admin-issued key already carries an implicit vetting of the recipient that
self-service cannot offer, so the scope that would matter here is simply
never issued. Nothing needs it: pushing never sends it, and a public feed
needs no authentication to read at all. If `FeedRead` is ever changed to
consult `feed_api_key_rules` per feed, this restriction can be revisited.

## [1.10.0] - 2026-09-01

### Added

- **`php spark pepite:purge <feed-slug> <package-id> [version]`** —
  permanently deletes a package, or one version of it: database rows and
  the stored `.nupkg`/`.nuspec`/icon/readme alike. Nothing else in Pépite
  does this on purpose — a published version is meant to be immutable, and
  unlisting only hides a version from discovery, the flat container still
  serves it by design. Neither helps when a published file has to stop
  existing outright, e.g. because it turns out to contain something that
  should never have been public. Prints exactly what it is about to
  delete and requires typing the package id back to confirm (`--yes` for
  scripted use); dependencies declared against a deleted version are
  removed with it.

### Upgrading

Nothing to migrate. This is a deliberately destructive, operator-run
command — nothing in the app calls it, and it does not appear in the
admin console.

## [1.9.1] - 2026-08-28

### Fixed

- **Illegible text in dark mode** on any `bg-body-tertiary` block — the
  Trusted Publishing setup snippet on a feed's Publishers page was the one
  that got reported, light-grey body text on a background stuck at
  Bootstrap's stock near-white. Root cause: `layout/main.php` overrides
  `--bs-tertiary-bg`, but Bootstrap's opacity-aware utilities
  (`.bg-body-tertiary` among them) read the separate `--bs-tertiary-bg-rgb`
  companion, which was never overridden and so stayed on Bootstrap's light
  default in both themes. Added the missing `-rgb` companions for every hex
  token this app overrides (`--bs-body-bg`, `--bs-body-color`,
  `--bs-emphasis-color`, `--bs-secondary-color`, `--bs-tertiary-bg`) in
  both the light and dark blocks.
- **The Trusted Publishing setup snippet** (GitHub Actions and GitLab
  CI/CD, on a feed's Publishers page and in `docs/trusted-publishing.md`)
  now separates the mint request's HTTP status from its body instead of
  piping straight into `jq`, so a refusal (401/403) surfaces Pépite's own
  error message instead of failing silently and turning into a confusing
  `dotnet nuget push` auth error two steps later. Also checks for an empty
  OIDC token up front, with a message pointing straight at the usual cause
  (`id-token: write` missing from the job's `permissions:`).

### Upgrading

Nothing to migrate. If a feed's Publishers page was screenshotted or its
workflow snippet already copied into a repo before this release, re-copy it
to pick up the more robust error handling — the previous version still
works, it just fails less legibly.

## [1.9.0] - 2026-08-27

### Added

- **The package page shows what was already being stored and never
  displayed** — authors, owners, license (linked when the nuspec gives a
  URL), project and repository links, copyright, package size, the SHA-512
  hash, tags as clickable badges that feed straight into the existing
  search, and the icon, when the package ships one. None of this needed a
  migration: `package_versions` already carried every column, parsed from
  the nuspec at push time and simply never read back.
- **An install snippet**, `.NET CLI` and `PackageReference` tabs, each with
  a copy button — the syntax was previously left for whoever's installing to
  remember or look up elsewhere.
- **Dependencies are grouped by target framework** instead of one flat
  table, matching nuget.org and BaGet.
- **Versions list downloads and publish date per version** — both already
  tracked (`package_versions.downloads`/`published_at`), only ever surfaced
  on the admin side before this.
- **"Used by"** — other packages in the same feed that depend on this one.
  New query (`PackageDependencyModel::usedBy()`), no new table.
- **The feed listing** shows an icon (or a generic placeholder), a truncated
  description and up to five tags per package, and can be sorted by name as
  well as by downloads (`?sort=name`). `PackageModel::search()` pulls the
  latest listed version's icon/description/tags via a correlated subquery
  rather than a second query per row.
- **An Atom feed of recently published versions**, per feed —
  `browse/{slug}/recent.atom`, linked from the feed page via the usual RSS
  icon. The last 30 listed versions across every package in that feed,
  newest first, for whoever would rather watch a feed reader than come back
  and check. A private feed 404s here the same as it does everywhere else.
- **Global search**, from a search box on the home page and a new "Search"
  nav link — one query across every *public* feed at once, instead of
  having to already be inside the right one. Results name which feed each
  hit came from; `PackageModel::search()`'s feed filter is now optional
  rather than required, so the existing per-feed search and the new global
  one share the same query and the same result partial
  (`web/packages/_list.php`).
- **A prerelease badge** next to any version that is one — the package
  page's header, its versions list, and the feed listing — reading the
  `is_prerelease` column that publishing already computes and stores.

### Upgrading

Nothing to migrate — every field this release surfaces was already stored,
and the new features (Atom feed, global search, prerelease badge) add no
tables or columns either.

- **The whole UI now runs on Bootstrap 5.3**, vendored locally rather than
  hand-rolled CSS — admin console, public browsing, the installer, and
  Shield's login/register pages, which previously pulled Bootstrap from a
  CDN into a layout of their own and looked like a different application
  entirely. One root cause behind two problems: the update panel shipped by
  `forgelab-me/ci4-updater` is itself written in Bootstrap classes, so
  without Bootstrap loaded most of it rendered unstyled, and Shield's
  bundled login page extended its own package layout instead of Pépite's.
  Both are now the same design system — `app/Config/Auth.php` points
  Shield's `layout` view at `layout/main`, and the update panel is
  published (`updater:setup --views`) and re-themed to use Pépite's accent
  instead of appearing broken.
- **Bootstrap and Bootstrap Icons are committed under `public/vendor/`**,
  not loaded from a CDN — the admin console and public pages still render
  with no third-party network request, including on a host with no outbound
  internet access at all. See [public/vendor/NOTICE.md](src/public/vendor/NOTICE.md)
  for versions and how to update them.
- Pépite's own palette (the warm accent, the light/dark pair) now bridges
  onto Bootstrap's CSS variable API instead of replacing Bootstrap's blue —
  dark mode still follows the OS via a media query, not a toggle or a
  `data-bs-theme` attribute that would need JavaScript on load.

### Upgrading

Nothing to migrate. If `app/Views/admin/updates.php` was already published
and hand-modified, `php spark updater:setup --views -f` was run to update it
here and will overwrite local customisations — port them across by hand if
that applies to your install.

- **The maintenance window is now automatic, not a manual toggle.** Pépite's
  own `App\Filters\Maintenance` and `pepite:maintenance on|off` predated
  `forgelab-me/ci4-updater` having anywhere to hook into — its own docblock
  said so outright. Since ci4-updater 2.14.0 it does: the package now holds
  a maintenance window open for exactly as long as an apply is writing
  files, panel or the new `updater:apply`/`updater:check` CLI alike
  (2.12.0), migrations included, and closes it on its own with a TTL if the
  process dies mid-write. Two separate, unlinked maintenance flags was a
  real footgun — an update applied via the CLI path was invisible to
  Pépite's own flag entirely. `Forgelabme\Ci4Updater\Filters\Maintenance` is
  now wired globally (`Config\Filters`), exempting `admin/updates/*` so a
  stuck update can still be reached, and a new
  [maintenance.php](src/app/Views/maintenance.php) view keeps the same JSON
  `503` a NuGet client got before for anything under `feeds/*`, and a plain
  page for everything else — previously only the NuGet protocol routes were
  covered at all; the admin console and public browsing pages had no
  protection from a mid-swap read.
- **`composer.json` and `composer.lock` now travel with a release that ships
  `vendor/`.** `publish.yml` builds `vendor/` from the lock file whenever it
  changed, but never shipped the two files describing what's in it — exactly
  the gap `ci4-updater` 2.17.0's root files closes. `Config\Updater` lists
  both in `$allowedFiles`; the workflow passes `--files
  composer.json,composer.lock` to `update:manifest` whenever `vendor` is
  covered.

### Upgrading

Nothing to migrate. If you run the update panel or `updater:apply` from a
shell, nothing changes about how you trigger it — only what happens while it
writes.

## [1.6.0] - 2026-08-26

### Added

- **Trusted Publishing now supports GitLab CI/CD**, alongside GitHub Actions
  — upgraded to `forgelab-me/ci4-trusted-publishing` 1.1.0. A feed's
  **Publishers** page has a provider picker, accepts GitLab's nested
  `group/subgroup/project` repository shape, and shows the matching
  `id_tokens:` YAML to paste. Self-hosted GitLab is configured via
  `Config\TrustedPublishing::$gitlabInstanceUrl` (or `.env`'s
  `trustedpublishing.gitlabInstanceUrl`) — gitlab.com is the default and
  needs nothing set. `POST .../publish/token` no longer assumes GitHub: it
  tries every enabled provider against its own signing keys and accepts
  whichever one the token was actually issued by.
- **Trusted publishers can pin the workflow**, not just the repository and
  environment — a new `workflow` column, populated from GitHub's
  `job_workflow_ref` or GitLab's `ci_config_ref_uri` with the triggering ref
  stripped off. Left blank it behaves exactly as before (any workflow in the
  repository satisfies the row); set it, and a run of any other pipeline
  file in the same repository is refused even if the environment matches. A
  refused mint's `403` names the exact workflow value the token carried, so
  there's nothing to guess when filling the field in.

### Upgrading

Run migrations — one new nullable column, `trusted_publishers.workflow`.
Existing trusted publisher rows are unaffected: an empty workflow matches
any pipeline file, same as before this release.

## [1.5.0] - 2026-08-25

### Added

- **Admin accounts, managed from the console** (`/admin/users`) — create a
  second admin, see who has access, remove it again. Previously the only way
  to add one was `php spark shield:user` from a terminal, which directly
  contradicted the project's own pitch: a shared host with no SSH. A solo
  operator will never notice this was missing; a small team adding a second
  person was stuck without shell access. Removing access demotes an account
  rather than deleting it — a Shield user backs package ownership elsewhere,
  and demoting is the reversible half of that, the same instinct as
  delisting a package instead of removing it. You can't remove your own
  access, and the last remaining admin can't be removed.
- **Rate limiting** on the endpoints nothing else throttled: pushing a
  package, unlisting/relisting, and the Trusted Publishing token exchange
  are now capped per IP (`App\Filters\RateLimit`), and `/login` and
  `/register` now carry Shield's own `AuthRates` filter (10 attempts/minute
  per IP) — it shipped with Shield but was never wired into a route. Both
  gaps meant nothing stood between an attacker and repeatedly trying API
  keys, replaying malformed OIDC tokens, or brute-forcing the login form.

### Upgrading

Nothing to migrate — both additions work with the existing schema.

## [1.4.2] - 2026-08-21

### Changed

- The package README renderer now runs on
  [`league/commonmark`](https://commonmark.thephpleague.com/) (with its GFM
  extension) instead of the hand-rolled regex parser from 1.4.1. That parser
  only ever understood headings, paragraphs and inline formatting — lists,
  blockquotes and tables had no block-level handling at all, so their lines
  fell through to the paragraph case and were squashed onto one run-on line.
  Extending it to cover what a real README needs (lists, tables, blockquotes,
  images, reference links, autolinks…) amounted to rebuilding GFM by hand,
  worse and less tested than the library that already exists for it.

### Security

- league/commonmark's own defaults don't carry over the scheme check 1.4.1
  added: raw HTML passes through untouched, and a `javascript:` link or
  image is allowed. `App\Libraries\Markdown` now pins `html_input: escape`
  and `allow_unsafe_links: false` explicitly, closing the same class of
  stored XSS on the new renderer.

## [1.4.1] - 2026-08-20

### Fixed

- A package README rendered on its public page could carry a Markdown link
  with a `javascript:` (or other non-http) URL. `esc()` encoded the
  characters but never checked the scheme, so the link still ran on click —
  a stored XSS reachable by anyone able to push to a feed. Links now render
  only for `http(s)://` and `mailto:`; anything else degrades to plain text.

## [1.4.0] - 2026-08-18

### Changed

- The admin console and public browsing pages are now entirely in English
  — feeds, API keys, packages, Trusted Publishing, and the web installer.
  Previously French. This project's documentation keeps its French edition
  ([README.fr.md](README.fr.md)); the running application does not.

## [1.3.1] - 2026-08-18

### Fixed

- `Config\Updater::$publicKeys` pointed at `config/keys/release-signing.pub`
  — the wrong case for `app/Config/Keys/`. Harmless on a case-insensitive
  filesystem, but on real hosting the public key was never found, and every
  signed release was refused.

## [1.3.0] - 2026-08-18

### Added

- **Trusted Publishing** — a GitHub Actions workflow can push without ever
  holding a long-lived API key, exchanging its own OIDC identity for a
  scoped, 15-minute one at push time instead. Set up per feed from its
  **Publishers** page, which shows the exact workflow YAML to paste. Built on
  [`forgelab-me/ci4-trusted-publishing`](https://github.com/forgelab-me/ci4-trusted-publishing).
  See [docs/trusted-publishing.md](docs/trusted-publishing.md).
- A footer on every page: copyright and a link back to the project.

### Fixed

- The update panel (`/admin/updates`) reported every outcome — an update
  applied, a failed download, a rollback, a refused signature — as
  flashdata the shared layout never rendered. Every one of those outcomes
  was previously invisible: the page reloaded and nothing said why.
- An upload that failed partway through (oversized body, truncated
  multipart) could leave its partially written temporary file behind on
  disk instead of being cleaned up.

### Upgrading

Run migrations (`php spark migrate --all`, or automatically via the Docker
entrypoint and the update panel) — one new table, `trusted_publishers`.
Nothing else changes: a feed with no trusted publisher configured behaves
exactly as before.

## [1.2.0] - 2026-08-16

Initial public release.

### Added

- **NuGet V3 protocol** — service index, flat container, registration (V2 and
  SemVer 2), search, autocomplete. `dotnet restore`, `dotnet nuget push`,
  Visual Studio and Rider connect to it with no special configuration.
- **Multiple feeds**, public or private, each with its own accepted package
  identifiers (`packageType`).
- **Scoped API keys** — per feed, per identifier pattern, with or without the
  right to create new identifiers. Ownership on first push.
- **Push, unlist, relist** via API key. Delisting only — a client already
  depending on a delisted version keeps restoring it normally.
- **Admin console** — feeds and API keys (create, edit, delete/revoke),
  browsing and moderating packages, download counts per version and per
  package.
- **Web installer** — checks PHP requirements, takes the database connection,
  migrates, creates the first administrator, locks itself after use.
- **Self-update** via [`ci4-updater`](https://github.com/forgelab-me/ci4-updater)
  — check, download, diff, apply, with automatic backup and migrations.
- **Docker image** — server plus MariaDB via `docker compose up -d`, with an
  idempotent entrypoint (migrations, admin account) on every start. See
  [docs/docker.md](docs/docker.md).
- Deployment guidance for shared hosting behind a CDN/WAF (Cloudflare) or a
  host-level WAF (o2switch/ModSecurity): both have blocked NuGet's `PUT`
  push in practice, and both need an explicit allow rule on `/feeds/*/api/v2/`.

### Upgrading

Nothing to migrate from — this is the first tracked release.
