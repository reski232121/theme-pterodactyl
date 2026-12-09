# Perbaikan temuan audit panel live

Tanggal: 2026-12-09
Versi theme: `1.2.1`
Sumber temuan: `changes/2026-12-09-live-panel-audit.md`

## 1. Bahasa Indonesia di client

Masalah: client meminta `/locales/locale.json?locale=id+en` lalu mendapat 302,
sehingga semua label tampil sebagai key mentah.

Penyebab sebenarnya: PHP membaca `+` di query string sebagai spasi, jadi nilai
`locale` yang diterima adalah `id en`. `LocaleRequest` hanya menerima `[a-z]{2}`
dan `LocaleController` memecah dengan `+`, jadi keduanya gagal.

Perbaikan:

- `LocaleRequest` menerima pemisah `+` atau spasi.
- `LocaleController` memecah daftar bahasa dengan `preg_split('/[\s+]+/')`.

## 2. Footer dan branding

- `LoginFormContainer.tsx`: footer memakai `themeManifest.brand` (nama, URL,
  tahun) dan tidak lagi menautkan pterodactyl.io.
- `PageContentBlock.tsx`: tahun footer tidak dobel saat tahun awal sama dengan
  tahun berjalan.
- `layouts/admin.blade.php`: footer admin memakai pola yang sama.
- `resources/lang/{en,id}/strings.php`: key `copyright` menjadi
  `&copy; :year ZeroSix`.

## 3. UI bawaan Pterodactyl

- `layouts/admin/theme.blade.php`: aturan baru untuk `.small-box` (kartu owner
  dan node di halaman server), `.info-box` (kotak hijau di node view),
  `.field-required`/`.field-optional`, dan input file browser.
- `admin/index.blade.php`: tombol bantuan menuju repo theme dan panel, bukan
  Discord/Documentation/Donation Pterodactyl.
- `admin/eggs/view.blade.php`: tombol "Update Egg" memakai `btn-primary`.
- `admin/announcements/index.blade.php`, `admin/activity/index.blade.php`,
  `admin/automatic_phpmyadmin/new.blade.php`: aksi utama memakai `btn-primary`.
- `admin/automatic_phpmyadmin/new.blade.php`: kotak "IMPORTANT" tanpa tautan
  diganti catatan singkat tentang key/IV dan `token.php`.
- `admin/automatic_phpmyadmin/index.blade.php`: label "None" memakai
  `label-default` dan tabel kosong menampilkan pesan.
- `admin/mounts/index.blade.php`: tabel kosong menampilkan pesan.
- `admin/nodes/view/settings.blade.php`: field SFTP alias memakai placeholder.
- `resources/scripts/assets/images/not_found.svg` dan `server_error.svg` diganti
  ilustrasi bertema gelap dengan aksen cyan/merah.
- `templates/wrapper.blade.php`: atribut `lang` di `<html>` mengikuti locale.
- `StatGraphs.tsx`: legenda grafik Network menampilkan teks Inbound/Outbound.
- `ServerResourceSummary.tsx`: kartu "Visible" tidak lagi menampilkan meter
  merah saat semua server terlihat.

## 4. Empty state client

File baru `resources/scripts/components/elements/EmptyState.tsx` memberi satu
kartu kosong bertema. Dipakai di `BackupContainer`, `DatabasesContainer`, dan
`ScheduleContainer`.

## Pemeriksaan

- `php -l` pada dua file PHP yang berubah: bersih.
- `php artisan view:cache`: sukses.
- `npx tsc --noEmit`: lulus.
- `npx eslint` pada semua file TS/TSX yang berubah: lulus.
- `vendor/bin/phpunit --filter AdminThemeScopeTest` tidak bisa dijalankan karena
  butuh database MySQL yang tidak tersedia di mesin ini.

## Belum dikerjakan

- Panel live belum menerima file ini; panel harus memakai arsip rilis baru.
- Sandi admin `admin` dan reCAPTCHA key bawaan adalah setelan server, bukan kode
  theme.

## Build dan rilis

- `yarn build:production` dijalankan lokal: "webpack 5.105.2 compiled successfully
  in 31342 ms", "Done in 34.45s", tanpa error.
- Tag `1.2.1` digeser dari `640f40572` ke `575e7b72` (commit perbaikan audit).
  Workflow `Release` (`run 48385315939`, event push, `head_branch` `1.2.1`)
  selesai `success` dalam kurang dari satu menit.
- Aset baru: `panel.tar.gz` sha256
  `8a53f5e82598c56e63122746cd6bd2d948d3fd0235eb4fef2163781fb82d9c3c`
  (1.972.016 byte) dan `panel.zip` sha256
  `7c69975b8314f0a5f88b68e8e8f9697e2cad8c3268db9281cc36b2a3ab75d5fe`
  (2.557.515 byte).
- `panel.tar.gz` diunduh dan dicek: 1.426 entri, `LocaleController.php` memakai
  `preg_split('/[\s+]+/', ...)`, `EmptyState.tsx` ada, dan `theme.json` tetap
  `1.2.1`.
