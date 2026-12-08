# Client translation keys tampil mentah saat bahasa Indonesia

Tanggal: 2026-12-08
Versi theme: tetap `1.2.1`

## Gejala

Setelah akun memakai bahasa `id`, dashboard client menampilkan key mentah:
`client.dashboard.showing_your_servers`, `client.summary.*`,
`client.status.running`, dan judul tab `client.dashboard.title`.

## Penyebab

`i18next` memuat bahasa aktif beserta fallback-nya dalam satu request, jadi
permintaannya menjadi:

```
/locales/locale.json?locale=id+en&namespace=strings
```

`LocaleRequest` hanya menerima locale dua huruf (`/^[a-z][a-z]$/`), sehingga
`id+en` gagal validasi dan endpoint membalas redirect (302), bukan JSON. Tidak
ada terjemahan yang masuk ke client, dan `t()` mengembalikan key apa adanya.
Bahasa Inggris tetap normal karena rantai bahasanya hanya `en`.

Ini hanya muncul setelah bahasa akun dipakai sebagai `lng` client; versi
sebelumnya mengunci `lng: 'en'`, jadi rantai bahasanya tidak pernah bergabung.

## Perbaikan

- `app/Http/Requests/Base/LocaleRequest.php` — aturan `locale` menerima satu
  sampai tiga kode bahasa dua huruf yang digabung `+`
  (`/^[a-z]{2}(\+[a-z]{2}){0,2}$/`), sehingga `id+en` lolos.
- `app/Http/Controllers/Base/LocaleController.php` — nilai `locale` dipecah per
  `+` dan setiap bahasa dimuat ke entri terpisah, menghasilkan
  `{"id":{"strings":…},"en":{"strings":…}}` sesuai bentuk yang diharapkan
  adapter multiload.

Perbaikan ini murni PHP: tidak perlu rebuild frontend, cukup file server yang
diperbarui.

## Verifikasi

- `php -l` kedua file bersih.
- Server lokal (`php -S`, sqlite):
  - `locale=id+en` → 200, 31.462 byte, berisi `id` dan `en`;
    `id` → "Menampilkan server Anda", `en` → "Showing your servers".
  - `locale=id` → 200 seperti sebelumnya.
  - `locale=id+en+fr+de` → 302 (di luar batas tiga bahasa).
- `phpunit tests/Unit` → 132 tes lulus.

Belum diverifikasi di panel live karena panel harus memakai file PHP yang baru.

## Rilis

- Tag `1.2.1` dipindah (force) dari `529d5a00d` ke `dc131833c`; push tag memicu
  workflow `Release` (`run 48053081413`, conclusion `success`). Versi tetap
  `1.2.1`.
- `panel.tar.gz` sha256 `80a9bcef…a3ad` (1.944.652 byte) dan `panel.zip` sha256
  `ae93f687…1b83` (2.507.196 byte); keduanya cocok dengan digest GitHub.
- Arsip dicek: `app/Http/Requests/Base/LocaleRequest.php` memuat aturan
  `id+en`, `LocaleController` memecah `+`, 11 file non-dokumen yang berubah
  identik dengan commit, dan `theme.json` tetap `1.2.1`.
