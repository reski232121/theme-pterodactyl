# ZeroSix Theme

ZeroSix is a free and open source [Pterodactyl theme](https://pterodactyl.io) built on top of NookTheme. It keeps the panel structure familiar while shipping a single, editable theme identity in `theme.json`.

![ZeroSix dashboard](.github/assets/screenshots/zerosix-dashboard.png)

<details>
<summary>View Screenshots</summary>

![ZeroSix login](.github/assets/screenshots/zerosix-login.png)
![ZeroSix server console](.github/assets/screenshots/zerosix-server.png)
![ZeroSix admin overview](.github/assets/screenshots/zerosix-admin.png)
</details>

## Compatibility

| ZeroSix | Pterodactyl Panel | PHP |
| --- | --- | --- |
| `1.2.1` | `1.15.3` | `8.2+` |
| `1.1.1` | `1.15.3` | `8.2+` |
| `1.1.0` | `1.15.3` | `8.2+` |
| `1.0.0` | `1.15.3` | `8.2+` |

The Git tag follows the theme version, not the Pterodactyl version. The panel
version a theme release is built on is declared in `theme.json`
(`"pterodactyl": "1.15.3"`) and checked by
`tests/Unit/Extensions/Themes/ThemeManifestTest.php`, so a theme tag cannot be
paired with the wrong panel base by accident.

## Installation

These steps update an existing panel in place. The release archives contain the theme source **plus the compiled frontend assets**, so no Node toolchain is required on the server.

### Enter Maintenance Mode

```bash
cd /var/www/pterodactyl

php artisan down
```

### Download and unpack the theme

Download the archive outside the panel directory, then extract it **over** the existing panel folder. Do not clone into `/var/www/pterodactyl`, because Git refuses to write into a non-empty directory.

`panel.tar.gz`:

```bash
curl -L -o /tmp/panel.tar.gz https://github.com/reski232121/theme-pterodactyl/releases/download/1.2.1/panel.tar.gz
tar -xzf /tmp/panel.tar.gz -C /var/www/pterodactyl
```

`panel.zip` (same result):

```bash
curl -L -o /tmp/panel.zip https://github.com/reski232121/theme-pterodactyl/releases/download/1.2.1/panel.zip
unzip -o /tmp/panel.zip -d /var/www/pterodactyl
```

Set permissions on the cache and storage directories:

```bash
chmod -R 755 storage/* bootstrap/cache
```

`.env` is not part of the archive, so your configuration is not overwritten. The `storage/` placeholders in the archive do not touch your uploads or logs.

### Update Dependencies

```bash
composer install --no-dev --optimize-autoloader
```

### Clear Compiled Template Cache

```bash
php artisan view:clear
php artisan config:clear
```

### Database Updates

```bash
php artisan migrate --seed --force
```

### Set Permissions

```bash
# If using NGINX or Apache (not on CentOS):
chown -R www-data:www-data /var/www/pterodactyl/*

# If using NGINX on CentOS:
chown -R nginx:nginx /var/www/pterodactyl/*

# If using Apache on CentOS
chown -R apache:apache /var/www/pterodactyl/*
```

### Restart Queue Workers

```bash
php artisan queue:restart
```

### Exit Maintenance Mode

```bash
php artisan up
```

## From Source

Clone outside the panel directory first, then copy the files in:

```bash
git clone --branch 1.2.1 --depth 1 https://github.com/reski232121/theme-pterodactyl.git /tmp/zerosix
rsync -a --exclude '.env' --exclude 'storage/' /tmp/zerosix/ /var/www/pterodactyl/
cd /var/www/pterodactyl
yarn install && yarn build:production
php artisan config:clear
```

## Rebranding

All theme identity lives in `theme.json` at the project root: name, brand, fonts, palette and sidebar width. Edit that file, then rebuild the frontend and clear the cached config:

```bash
yarn build:production
php artisan config:clear
```

The palette is consumed by PHP/Blade (`config('theme.*')`), CSS custom properties (`resources/views/layouts/theme.blade.php`), the React panel (`resources/scripts/theme/custom.ts`), the admin area (`resources/views/layouts/admin/theme.blade.php`) and the Tailwind build, so there is only one place to change it. The Tailwind build stops with the list of missing keys if `theme.json` is incomplete, and `tests/Unit/Extensions/Themes/ThemeManifestTest.php` checks the manifest in CI.

The panel name itself comes from `APP_NAME` in `.env` (it falls back to
`Pterodactyl`), so set `APP_NAME=ZeroSix` there to rebrand the page title, the
admin header and the emails as well.

`brand.logo`, `brand.favicon` and `brand.login_background` in `theme.json` brand
the front end without touching a view: the logo replaces the header and login
mark, the favicon replaces the stock panel icons, and the login background is
layered behind the sign-in card. Point them at files under `public/`, e.g.
`/assets/svgs/zerosix-logo.svg`. Leave any of them `null` to keep the stock
image. The panel's 503 maintenance page uses the same values, so `php artisan
down` shows a branded page.

## Announcements and activity

Administrators can write announcements under **Admin → Announcements**. Each one
has a title, a message, a level (info, success, warning or danger) and an
optional display window. Active announcements appear at the top of every panel
page, including the login page, and each user can dismiss them in their browser.

**Admin → Activity Log** lists the newest activity across the panel with the
actor, event key and translated description, and can be filtered by event prefix
or user email. The page is read-only.

## Language

Every account can pick **English** or **Bahasa Indonesia** under **Account →
Language**. The choice is stored on the account (`users.language`) and applied by
`LanguageMiddleware`, so activity logs, validation messages and panel strings are
served in that language. Indonesian translations live in `resources/lang/id`.
The admin panel is always served in English, whatever the account preference,
because its views and admin-only namespaces are only shipped in English. Run
`php artisan migrate` after upgrading: announcements need their own table.

## Upstream Sync

The panel base follows `pterodactyl/panel`, the theme layer does not. The synced
base is recorded in `scripts/upstream/last-sync`; check it with:

```bash
scripts/upstream/sync.sh
```

The script fetches the upstream tags and prints only the changes in files the
theme does not own. The panel history is linear, so an upstream release is
applied as a patch (`scripts/upstream/sync.sh --patch /tmp/upstream.patch` then
`git apply --3way /tmp/upstream.patch`) instead of a merge, which would reattach
the upstream commits and their authors. Then bump `config/app.php` and
`theme.json` (`pterodactyl`) together and rebuild the frontend. See
[CONTRIBUTING.md](./CONTRIBUTING.md) for the full checklist.

CI checks the history with `scripts/upstream/check-history.sh` and fails when a
merge commit or a commit from another author is reachable from `main`.

## Documentation

* [Panel Documentation](https://docs.pterodactyl.io/v1/panel/getting-started)
* [Wings Documentation](https://docs.pterodactyl.io/v1/wings/installing)

## License

ZeroSix is maintained by [reski232121](https://github.com/reski232121).

The Pterodactyl copyright notice and the full MIT license text ship unchanged in
[LICENSE.md](./LICENSE.md).

ZeroSix theme edits released under the [GNU GPLv3 License](./NookLicense.md).

An installation combines both, so [NOTICE.md](./NOTICE.md) lists which files are
under which license.
