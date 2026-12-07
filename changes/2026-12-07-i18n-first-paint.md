# Terjemahan client tidak lagi tampil sebagai key mentah

## Ringkasan

- Gejala di panel live `1.2.1`: halaman client (dashboard, account, server, dan
  navigasi) menampilkan key mentah seperti `client.dashboard.title`,
  `CLIENT.DASHBOARD.SHOWING_YOUR_SERVERS`, `client.account.*`,
  `CLIENT.FORMS.*`, dan `client.status.offline` alih-alih teks terjemahan.
- Penyebab: `i18n.init()` asinkron dan tidak ditunggu sebelum render, serta
  namespace `strings` tidak dideklarasikan di `ns`, sehingga komponen bisa
  render sebelum bundel locale `strings` siap.
- Perbaikan:
  - `resources/scripts/i18n.ts`: tambah `ns: ['strings']` dan
    `defaultNS: 'strings'`.
  - `resources/scripts/index.tsx`: `ReactDOM.render` dipindah ke dalam
    `.then()` dari `i18n.init()`.
- Versi tetap `1.2.1`; tidak ada perubahan bahasa/struktur.

## Verifikasi

- `corepack yarn tsc --noEmit` bersih.
- `corepack yarn lint` bersih.
- `corepack yarn jest`: 7 suite / 54 test lulus.
- `corepack yarn build:production`: sukses (webpack compiled successfully).
