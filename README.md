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

- Pterodactyl Panel `1.15.3`
- PHP `8.2+`
- Theme version `1.0.0` (the Git tag follows the theme version, not the Pterodactyl version)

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

The palette is consumed by PHP/Blade (`config('theme.*')`), CSS custom properties (`resources/views/layouts/theme.blade.php`), the React panel (`resources/scripts/theme/custom.ts`) and the Tailwind build, so there is only one place to change it. The Tailwind build stops with the list of missing keys if `theme.json` is incomplete, and `tests/Unit/Extensions/Themes/ThemeManifestTest.php` checks the manifest in CI.

## Documentation

* [Panel Documentation](https://pterodactyl.io/panel/1.0/getting_started.html)
* [Wings Documentation](https://pterodactyl.io/wings/1.0/installing.html)

## License

Pterodactyl® Copyright © 2015 - 2023 Dane Everitt and contributors.

Pterodactyl code released under the [MIT License](./LICENSE.md).

ZeroSix theme edits released under the [GNU GPLv3 License](./NookLicense.md).
