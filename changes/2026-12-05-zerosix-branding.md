# Rebranding theme jadi ZeroSix

Tanggal: 2026-12-05

## Perubahan

- `theme.json` — id `zerosix`, nama `ZeroSix`, brand `ZeroSix`, palet baru:
  - `primary`: cyan (50 `#ecfeff` … 600 `#0891b2` … 900 `#164e63`)
  - `surface`: `700 #101418`, `800 #151a20`, `900 #0a0d11`
  - `black`: `#0a0d11`, `text.main`: `#e8f0f5`, `text.muted`: `#94a3b8`
- `app/Extensions/Themes/ThemeManifest.php` — nilai `DEFAULTS` disamakan dengan
  manifest baru, supaya panel tetap konsisten walau `theme.json` hilang.
- `point.md` — catatan keputusan branding.

Tidak ada file lain yang perlu diubah: `config/theme.php`, `tailwind.config.js`,
`resources/scripts/theme/*`, dan `layouts/theme.blade.php` semuanya membaca manifest.

## Verifikasi

- `node_modules` lama (npm, hanya typescript + ts-essentials) dihapus, lalu
  `yarn install` bersih: sukses dalam 60,85s, `yarn.lock` tidak berubah.
- `yarn build:production`: sukses (`webpack 5.105.2 compiled successfully`),
  `public/assets/manifest.json` dan bundle baru dibuat.
- Bundle hasil build memuat string `ZeroSix` dan hex surface baru `#151a20`;
  hex lama `#1d202a` sudah tidak ada, jadi palet dari `theme.json` benar-benar
  terbawa ke Tailwind.
- `yarn tsc`: 21 error `TS2307` (`Cannot find module './style.module.css'`).
  Semuanya sudah ada sebelumnya di file komponen server/files dan bukan berasal
  dari perubahan theme; tidak ada error di `theme/*`, `App.tsx`, atau
  `PageContentBlock.tsx`.
