# Theme layer dari base NookTheme

Tanggal: 2026-12-05

## Tujuan

Membuat theme Pterodactyl sendiri di atas base NookTheme (Pterodactyl 1.15.2) tanpa
mengubah struktur project bawaan, dengan satu file sebagai sumber identitas theme.

## Sumber kebenaran

`theme.json` di root project. Isinya: id, nama theme, versi, author, brand (nama,
url, tahun), font, palet warna (primary, black, surface, text) dan lebar sidebar.

File ini dipakai oleh tiga sisi:

| Sisi | Konsumen | File |
| --- | --- | --- |
| PHP / Blade | `ThemeManifest`, `config('theme.*')` | `app/Extensions/Themes/ThemeManifest.php`, `config/theme.php` |
| CSS variable | `ThemeCssVariables` | `app/Extensions/Themes/ThemeCssVariables.php`, `resources/views/layouts/theme.blade.php` |
| React | `themeManifest`, `customTheme` | `resources/scripts/theme/manifest.ts`, `resources/scripts/theme/custom.ts` |
| Tailwind (build) | `tailwind.config.js` | `tailwind.config.js` |

## Perubahan

### File baru

- `theme.json` — manifest theme.
- `app/Extensions/Themes/ThemeManifest.php` — pembaca manifest dengan default aman
  dan akses dot notation (`colors.primary.600`).
- `app/Extensions/Themes/ThemeCssVariables.php` — mengubah manifest menjadi
  CSS custom property yang dipakai stylesheet lama, dengan sanitasi nilai.
- `config/theme.php` — expose manifest ke Laravel (`config('theme.name')`, dst).
- `resources/views/layouts/theme.blade.php` — menyuntik blok `html:root` ke head,
  dipakai halaman React maupun admin.
- `resources/scripts/theme/manifest.ts` — akses manifest bertipe untuk frontend.
- `resources/scripts/theme/custom.ts` — override `NookTheme` dari manifest.

### File yang diubah (digabung, tidak menimpa logika lama)

- `resources/scripts/theme/index.ts` — ekspor `customTheme`, `themeManifest`, dan tipenya.
- `resources/scripts/components/App.tsx` — `NookThemeProvider theme={customTheme}`.
- `resources/scripts/components/elements/PageContentBlock.tsx` — footer memakai brand
  dari manifest.
- `tailwind.config.js` — palet `primary`, `black`, `neutral` 700–900 dan font header
  dibaca dari `theme.json`; duplikasi key `neutral` dirapikan.
- `tsconfig.json` — `resolveJsonModule` agar `theme.json` bisa diimpor.
- `resources/views/templates/wrapper.blade.php`, `resources/views/layouts/admin.blade.php` —
  include `layouts.theme`, meta `theme-color` dari manifest, copyright admin dari brand.
- `resources/views/admin/index.blade.php` — nama theme pada banner versi.

## Catatan

- `resources/scripts/assets/css/sidebar.css` tetap menjadi fallback default. Blok dari
  `theme.blade.php` memakai selektor `html:root` sehingga selalu menang.
- Jika konfigurasi di-cache (`php artisan config:cache`), jalankan `php artisan config:clear`
  setelah mengubah `theme.json`.
- Setelah mengubah `theme.json`, aset frontend perlu di-build ulang (`yarn build`) karena
  Tailwind membaca palet saat build.
