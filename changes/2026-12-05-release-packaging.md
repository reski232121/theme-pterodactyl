# Perbaikan instalasi release 1.0.0 dan aset panel

Tanggal: 2026-12-05

## Masalah

1. Langkah instalasi di release 1.0.0 memakai `git clone` langsung ke
   `/var/www/pterodactyl`, padahal folder itu sudah terisi panel. `git clone`
   menolak menulis ke folder yang tidak kosong, jadi langkahnya pasti gagal.
2. Release belum punya aset sama sekali, sehingga langkah yang mengunduh
   `panel.tar.gz` juga tidak punya sumber.
3. `.github/workflows/release.yaml` warisan NookTheme hanya jalan untuk tag `v*`
   (format versi Pterodactyl), memakai `yarn tsc` yang sudah gagal karena error
   bawaan, dan membuat release draft dari `RELEASE_CHANGELOG`.

## Perubahan

- **Isi release 1.0.0** (`GITHUB_UPDATE_A_RELEASE`): langkah instalasi diganti
  menjadi mengunduh arsip di `/tmp` lalu mengekstraknya **ke atas** folder panel,
  ditambah varian zip dan jalur "from source" yang clone ke `/tmp` lalu `rsync`.
- **`scripts/packaging/package.py`** (baru): pembuat `panel.tar.gz` dan
  `panel.zip` dari direktori kerja. Menyertakan `public/assets` hasil build,
  membuang `.git`, `node_modules`, `vendor` dan folder output, lalu memverifikasi
  `theme.json`, `config/theme.php`, `public/assets/manifest.json` dan
  `resources/scripts/theme/manifest.ts` ada di kedua arsip.
- **`.github/workflows/release.yaml`**: dipicu tag versi theme (`[0-9]*`) atau
  `workflow_dispatch` dengan input `tag`, build dari tag itu, menolak tag yang
  tidak sama dengan `version` di `theme.json`, memaket lewat script di atas, lalu
  melampirkan kedua arsip ke release (membuat release bila belum ada).
  - Catatan: dispatch checkout tag, dan tag lama belum memuat script ini. Karena
    itu script diambil dari `main` lewat `git show FETCH_HEAD:...`, sementara
    panelnya tetap dibangun dari tag.

## Hasil

Release 1.0.0 sekarang punya dua aset:

- `panel.tar.gz` — 2.238.346 byte
- `panel.zip` — 2.835.216 byte

Run `47501216123` dan `47501826198` gagal: pertama karena runner tidak punya
binary `zip`, kedua karena script belum ada di tag. Run ketiga sukses dan
mengunggah kedua aset.

## Verifikasi

- Script dijalankan lokal: `ZeroSix 1.0.0: 1447 files packaged`,
  `release/panel.tar.gz 2.14 MiB`, `release/panel.zip 2.70 MiB`, exit 0.
- Isi arsip diperiksa lokal: `theme.json`, `config/theme.php`,
  `public/assets/manifest.json`, `resources/scripts/theme/manifest.ts` ada di tar
  dan zip; tidak ada entri `.git`, `node_modules`, `vendor`, atau `release`.
- Ukuran aset di GitHub sama dengan hasil lokal, jadi arsip yang terlampir adalah
  arsip yang sama.
