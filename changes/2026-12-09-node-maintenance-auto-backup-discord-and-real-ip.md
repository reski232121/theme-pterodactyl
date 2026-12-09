# Node maintenance badge, automatic backup and Discord notifications

Date: 2026-12-09
Version: 1.2.1 (unchanged)

This change adds the three third-party addons that earlier were skipped, plus a
fix for the client address in the activity log. The user asked for the addons
because they do different work than the panel features that looked similar.

## 1. Real client address in the activity log

Problem: every activity log row showed `127.0.0.1`, because the panel runs
behind a reverse proxy and the proxy address was stored.

Fix:

- New `app/Http/Middleware/TrustProxies.php`. It replaces the Laravel default in
  the global middleware stack and reads `config/trustedproxy.php`.
- `config/trustedproxy.php` now parses `TRUSTED_PROXIES` and, when it is empty,
  trusts loopback and private network ranges (`127.0.0.1`, `::1`, `10/8`,
  `172.16/12`, `192.168/16`). `*` and `**` still work. With a proxy on the same
  host or network, the activity log and the audit log now record the visitor
  address from `X-Forwarded-For`.
- `AuditLog::instance()` uses the same request address as the activity log.

The activity log reads `Request::ip()`, so no table or controller change was
needed. The web server must send `X-Forwarded-For` (or `X-Real-IP`) for this to
work.

## 2. Node maintenance (addon "Node Maintenance")

The theme already blocked server routes on a node in maintenance and already
showed `ConflictStateRenderer` to users. This change adds the missing addon
part: an "Under Maintenance" badge next to the server name on the console page.
Root admins keep full access, as before.

## 3. Automatic backup (addon "Automatic Backup")

Panel-wide daily file backup with retention. The panel has no database backup
feature, so the database part of the addon is not included.

- Migration `2026_12_09_000004` adds `backups.is_automatic` (default false) and
  an index on `(server_id, is_automatic)`.
- `Backup` model: `is_automatic` cast, default, validation rule and the
  `automatic()` scope.
- `InitiateBackupService::setAutomatic()` marks a backup as automatic.
- `AutomaticBackupSettings` reads and writes the options. Defaults live in
  `config/backup.php`; saved values live in the settings table
  (`settings::backup:auto:*`) and reach `config()` through
  `SettingsServiceProvider`.
- `AutomaticBackupService` creates one backup per eligible server and removes
  old automatic backups. Retention keeps every backup inside the day window,
  the first backup of each kept week and the first backup of each kept month.
  All counters at 0 keeps every automatic backup. The newest automatic backup
  is always kept. When the server is full, the oldest automatic backup is
  removed first; a user backup is never removed for this.
- `p:backups:auto` command, scheduled daily at the saved time and only when
  enabled.
- Admin page `Admin -> Auto Backup` (`/admin/backup`) with status, run time,
  days/weeks/months, name and excluded nodes. Includes a form request with
  bounds and a node existence check.
- Client API: automatic backups are removed from the normal backup list and
  returned in the `automatic_backups` meta key. Delete, lock and rename
  requests on an automatic backup return HTTP 400. Download and restore stay
  allowed.
- Client UI: `AutomaticBackups` section under the backup list with download and
  restore only.

## 4. Discord notifications (addon "Discord Notifications")

The theme already posted server activity to one webhook. This change adds the
missing addon parts, with the security problems of the original addon removed.

- Migration `2026_12_09_000005` adds `servers.webhook_url`.
- A server webhook overrides the panel webhook for that server's activity.
  Admins set it on the server details page and during server creation; the
  owner can set it on the client settings page. The rename endpoint records a
  `server:settings.webhook` activity entry.
- `DiscordWebhookService` sends the embeds. It accepts only
  `https://discord.com/api/webhooks/...` and `https://discordapp.com/...`
  through `ValidDiscordWebhookUrl`, so a server URL cannot be used to reach an
  internal address (SSRF). Delivery has a 4 second timeout and a failure is
  logged, never thrown.
- Sensitive keys and events (password, token, secret, API key, authorization,
  cookie) are removed before sending.
- Admin actions: `NotifyDiscordOfAdminAction` middleware on the admin route
  group posts one embed for a successful create, update or delete. It can be
  turned off on the Advanced settings page.
- Advanced settings now has the bot username, embed author, embed color and the
  admin-action switch. The webhook URL field validates as a Discord URL.

The original addon used `curl` with no validation, posted the full request
payload (including secrets) and blocked the request until Discord answered.
None of that is kept.

## Tests and checks

- New `tests/Unit/Rules/ValidDiscordWebhookUrlTest.php`: 8 tests pass.
- PHP lint on every changed file is clean.
- `php-cs-fixer` clean on the new and changed PHP files.
- `phpstan` reports 27 findings, all in old files and present before this
  change; no new finding from this change.
- `php artisan view:cache` succeeds and `route:list` lists the new admin route.
- `yarn tsc --noEmit`, `yarn eslint resources/scripts` and
  `yarn build:production` succeed.

## Not checked

- The live panel was not opened. The new admin page, the automatic backup
  section, the badge and the real address in the log need a manual check on a
  running panel.
- `TRUSTED_PROXIES` must match the deployment. If Cloudflare is in front of the
  panel, add the Cloudflare ranges to that variable.
