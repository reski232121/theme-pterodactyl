# ZeroSix Theme

ZeroSix is a free and open source [Pterodactyl theme](https://pterodactyl.io) built on top of NookTheme. It keeps the panel structure familiar while shipping a single, editable theme identity in `theme.json`.

![Image](https://i.imgur.com/AFjHGBr.png)

<details>
<summary>View Screenshots</summary>

![Image](https://i.imgur.com/CNxF3iT.png)
![Image](https://i.imgur.com/IflRtEX.png)
![Image](https://i.imgur.com/dnxV2CS.png)
</details>

## Compatibility

| ZeroSix | Pterodactyl Panel | PHP |
| --- | --- | --- |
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
curl -L -o /tmp/panel.tar.gz https://github.com/reski232121/theme-pterodactyl/releases/download/1.0.0/panel.tar.gz
tar -xzf /tmp/panel.tar.gz -C /var/www/pterodactyl
```

`panel.zip` (same result):

```bash
curl -L -o /tmp/panel.zip https://github.com/reski232121/theme-pterodactyl/releases/download/1.0.0/panel.zip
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
git clone --branch 1.0.0 --depth 1 https://github.com/reski232121/theme-pterodactyl.git /tmp/zerosix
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
