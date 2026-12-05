# theme.json jadi satu-satunya sumber nilai theme

Tanggal: 2026-12-05

## Masalah

`ThemeManifest::DEFAULTS` menyimpan salinan penuh palet dari `theme.json`. Kalau salah
satunya diubah, panel tetap jalan dengan nilai yang berbeda tanpa ada yang gagal, jadi
selisihnya tidak kelihatan.

## Perubahan

- `app/Extensions/Themes/ThemeManifest.php` — `DEFAULTS` dihapus. `all()` sekarang
  mengembalikan isi `theme.json` apa adanya, tanpa merge, tanpa salinan.
- `app/Extensions/Themes/ThemeCssVariables.php` — tidak lagi menyimpan hex. Peta
  `--variable => path` tetap ada (itu pemetaan, bukan nilai); variable yang nilainya
  tidak ada di manifest dilewati, sehingga fallback `:root` di
  `resources/scripts/assets/css/sidebar.css` yang dipakai.
- `config/theme.php` — tidak lagi memberi nilai default kedua; hanya meneruskan
  hasil manifest.
- `resources/views/templates/wrapper.blade.php`, `resources/views/layouts/admin.blade.php`,
  `resources/views/admin/index.blade.php` — fallback nama/hex dihapus; nama jatuh ke
  `config('app.name')`, dan `<meta name="theme-color">` hanya dirender kalau
  `colors.surface.900` ada.
- `tailwind.config.js` — memvalidasi manifest saat build. Kalau `colors.primary` 50–900,
  `colors.surface` 700–900, `colors.black` atau `fonts.header` tidak ada, build
  berhenti dengan daftar key yang hilang, bukan diam-diam menghasilkan theme separuh.
- `tests/Unit/Extensions/Themes/ThemeManifestTest.php` — test baru yang jalan di
  `.github/workflows/ci.yaml` (`phpunit tests/Unit`) dan menggagalkan CI kalau
  `theme.json` kehilangan nilai atau PHP menambahkan salinan sendiri.

## Sisa salinan yang memang disengaja

- `resources/scripts/theme/defaults.ts` — default NookTheme untuk nilai yang tidak
  diatur theme (skala font, spacing, shadow). Bukan salinan palet theme.
- `resources/scripts/assets/css/sidebar.css` — `:root` fallback CSS kalau manifest
  tidak terbaca; ini satu-satunya cadangan visual panel.

## Verifikasi

- `yarn build:production` sukses (`webpack 5.105.2 compiled successfully`), bundle
  memuat surface baru `#151a20`.
- Guard diuji dua arah dengan memalsukan `theme.json`: manifest tidak lengkap →
  build melempar `theme.json is missing required theme values: ...`, manifest lengkap →
  lolos dan `primary.600 = #0891b2`.
- Grep: tidak ada hex palet di `app/`, `config/`, `resources/`, `tests/`.
- Parser PHP: keempat file PHP lolos parse. `phpunit` tidak bisa dijalankan di sandbox
  ini (tidak ada binary PHP), jadi test baru belum dieksekusi di sini.
