# Fitur 1.1.0: branding, maintenance, bahasa, announcement, widget, audit

Enam fitur yang disetujui, tanpa Blueprint dan tanpa framework addon eksternal.

## 2. Branding lengkap

- `theme.json` → `brand.logo`, `brand.favicon`, `brand.login_background`
  (default logo `/assets/svgs/zerosix-logo.svg`, dua lainnya `null`).
- `resources/views/layouts/admin.blade.php`: favicon dan logo header dari manifest.
- `resources/views/templates/wrapper.blade.php`: favicon dan `window.ZeroSixBranding`.
- `LoginFormContainer.tsx` memakai `brand.logo`; `LoginContainer.tsx` memasang
  `brand.login_background` selama halaman login terbuka lalu memulihkannya.
- Aset baru: `public/assets/svgs/zerosix-logo.svg`.

## 3. Halaman maintenance bertema

- `resources/views/errors/503.blade.php` memakai `layouts.theme` (variabel palette
  dari `theme.json`), nama brand dan logo. Otomatis dipakai `php artisan down`.

## 4. Bahasa Indonesia

- `resources/lang/id/`: activity, auth, strings, validation, passwords,
  pagination, exceptions, dashboard/index, dashboard/account, server/users.
  Namespace admin tetap Inggris lewat fallback.
- `users.language` sudah ada; `LanguageMiddleware` sudah memakainya.
- Endpoint baru `PUT /api/client/account/language` +
  `UpdateLanguageRequest` (`in:en,id`), event aktivitas
  `user:account.language-changed`.
- `AccountOverviewContainer` mendapat kartu Language (`UpdateLanguageForm.tsx`,
  `updateAccountLanguage.ts`); `resources/scripts/i18n.ts` memakai bahasa akun.
- `resources/lang/en/activity.php` mendapat label `language-changed`.

## 5. Announcement banner

- Migrasi `announcements`, model `Announcement` dengan scope `visible()`
  (aktif + dalam jendela waktu).
- Admin: `/admin/announcements` (list + form buat), `/admin/announcements/view/{id}`
  (edit + hapus), menu sidebar baru.
- Banner `partials/announcements/banner.blade.php` tampil di semua halaman panel
  termasuk login, dengan tombol tutup per browser (localStorage
  `zerosix:announcements:dismissed`). Query dibungkus `try/catch` supaya panel
  tidak rusak sebelum migrasi dijalankan.

## 6. Widget ringkasan server di dashboard

- `ServerResourceSummary.tsx` mengambil resource maksimal 6 server pertama lewat
  endpoint client yang sudah ada, polling 15 detik, dan menampilkan jumlah
  server, CPU total, memori dan disk (dengan meter terhadap limit).
- Dipasang di `DashboardContainer.tsx` di atas daftar server.

## 9. Audit log admin

- `/admin/activity` (`ActivityLogController`), read-only, 50 baris per halaman,
  filter awalan event dan email/nama pengguna.
- Deskripsi event memakai terjemahan `activity.*` (ikut bahasa pengguna), jadi
  page ini juga menampilkan versi Indonesia.

## Versi dan verifikasi

- `theme.json` naik ke `1.1.0`; README diperbarui (kompatibilitas, branding,
  announcements/activity, bahasa).
- Unit test baru: `BrandingAndMaintenanceTest`, `IndonesianLocaleTest` (paritas
  kunci en/id), `AnnouncementFeatureTest`, `DashboardSummaryTest`,
  `AdminActivityLogTest`.
- Dicek: `phpunit --testsuite Unit`, `yarn tsc --noEmit`, `yarn lint`,
  `yarn build:production`, `php artisan view:cache`, `php-cs-fixer` (dry-run).

## Widget dashboard memakai data baris server

- `resources/scripts/lib/serverResourceStore.ts` menjadi satu-satunya pemilik
  polling resource: satu timer dan satu request per server, dibagi lewat
  ref-count `subscribeToServerResources(uuids, listener)`.
- `ServerRow.tsx` dan `ServerResourceSummary.tsx` berlangganan ke store yang sama,
  jadi ringkasan dashboard tidak lagi memanggil endpoint resource sendiri.
  Polling berhenti saat subscriber terakhir lepas, dan server yang ditangguhkan
  atau berada di node maintenance tidak diminta sama sekali.
- `resources/scripts/lib/serverResourceStore.spec.ts` menguji dedupe request,
  timer tetap hidup selama masih ada subscriber, dan snapshot cache untuk
  subscriber yang datang belakangan.

## Polling hanya untuk baris yang terlihat

- `resources/scripts/lib/useElementVisibility.ts` memasang `IntersectionObserver`
  per baris server; tanpa dukungan observer, elemen dianggap terlihat.
- `ServerRow` baru berlangganan resource saat baris masuk viewport dan melepas
  langganan saat keluar layar, jadi halaman dengan banyak server tidak lagi
  mengirim satu request per baris setiap 30 detik.
- `ServerResourceSummary` memakai `subscribeToActiveServerResources`: ia hanya
  mengikuti server yang sedang di-poll baris yang terlihat dan tidak pernah
  memulai request sendiri. Angka ringkasan mengikuti apa yang tampil di layar.
- Test: `serverResourceStore.spec.ts` (termasuk langganan dinamis) dan
  `useElementVisibility.spec.ts` (masuk/keluar viewport, cleanup, fallback).

## Fix: route binding announcement memakai id

- Log produksi 1.1.0: `SQLSTATE[42S22] Unknown column 'uuid'` pada
  `select * from announcements where uuid = 1` saat membuka
  `/admin/announcements/view/1`.
- Penyebab: `Pterodactyl\Models\Model::getRouteKeyName()` mengembalikan `uuid`
  untuk semua model, sedangkan tabel `announcements` hanya punya `id`.
- Perbaikan: `Announcement::getRouteKeyName()` mengembalikan `id`; view dan
  controller memang sudah mengirim `$announcement->id`. Test baru memastikan
  route key-nya `id` dan route tidak memakai `{announcement:uuid}`.

## Rilis 1.1.1

- Versi tema dinaikkan ke `1.1.1` (panel base tetap `1.15.3`) agar perbaikan
  binding announcement ikut terpaket di `panel.tar.gz`/`panel.zip`.
- README: baris kompatibilitas `1.1.1` dan tautan unduhan/clone diarahkan ke
  rilis 1.1.1.
- Tidak ada perubahan database; cukup ekstrak arsip lalu reload PHP-FPM.

## 1.2.1 (tahap 1): token warna, shell sidebar, terjemahan client

- `theme.json` menambah token semantik: `colors.border`, `colors.surface.950`,
  dan `colors.state.{success,warning,danger,info}`. `ThemeCssVariables` memetakan
  token itu ke `--color-border`, `--color-surface-sunken`, `--state-*`, dan
  `--sidebar-bg`, dan `tailwind.config.js` memakai `state` serta border default
  dari manifest.
- `sidebar.css` dirombak: sidebar memakai surface paling gelap dengan border
  kanan tipis, item berupa baris ikon 20px + label, dan halaman aktif ditandai
  bar cyan 2px di kiri alih-alih blok warna penuh. Topbar memakai surface yang
  sama dengan border bawah.
- Label navigasi client diterjemahkan lewat `resources/scripts/lib/navigationLabels.ts`
  dan namespace `strings` (`client.nav.*`), dipakai `DashboardRouter` dan
  `ServerRouter`. Tab browser ikut memakai judul terjemahan.
- Terjemahan client ditambahkan untuk topbar, dashboard (ringkasan, toggle,
  empty state), halaman akun, form password/email/2FA, dan pemilih bahasa di
  `resources/lang/{en,id}/strings.php` (`client.*`). Sebelumnya SPA selalu
  Inggris meski bahasa akun sudah `id`.
- Activity log: `App\Extensions\ActivityLog\ActivityDescription` mengubah event
  `auth:success` menjadi key `activity.auth.success` sebelum lookup, dengan
  fallback nama event yang mudah dibaca. Controller mengirim deskripsi per log
  dan view tidak lagi menampilkan key mentah.

## 1.2.1 (tahap 2): kartu metrik dan pill status

- `ServerResourceSummary` sekarang satu baris empat kartu sejajar (2 kolom di
  mobile, 4 di desktop): label + ikon, angka besar `tabular-nums`, meter tipis
  1.5px di bawahnya, dan caption limit. Meter memakai `bg-cyan-500` untuk normal,
  `bg-state-warning` mulai 70%, dan `bg-state-danger` mulai 90%. Tidak ada lagi
  meter yang menggantung di baris kedua.
- `ServerRow` tidak lagi memakai bar merah di tepi kanan. Status dirender sebagai
  pill bulat di samping nama server dengan latar transparan: hijau (`success`)
  untuk berjalan, kuning (`warning`) untuk starting/stopping/install/maintenance,
  merah (`danger`) untuk suspended atau connection error, cyan (`info`) untuk
  transfer, dan abu (`muted`) untuk offline. Semua warna berasal dari token
  `colors.state`.
- Label status baru di `client.status.*` (en/id), dan ikon baris memakai kotak
  44px rounded-lg, bukan lingkaran besar bawaan `GreyRowBox`.

## 1.2.1 (tahap 3): halaman server

- `ServerRow`: batas `Unlimited` sekarang memakai `client.summary.unlimited`
  (termasuk CPU), tidak ada lagi teks Inggris hardcoded.
- `StatBlock` dirombak: bukan lagi kartu dengan strip warna di tepi, melainkan
  kartu `bg-neutral-800` ber-border `--color-border` dengan ikon 40px dan label
  uppercase kecil. Pemakaian tinggi dirender sebagai titik status
  `bg-state-warning` / `bg-state-danger` di samping judul.
- `ServerDetailsBlock` memakai `getTone()` yang mengembalikan token state, bukan
  `bg-red-500`/`bg-yellow-500`; judul Address/Uptime/CPU Load/Memory/Disk/
  Network dan label "Offline" diterjemahkan lewat `client.console.*` dan
  `client.status.offline`.
- `PowerButtons` (Start/Restart/Stop/Kill dan dialog konfirmasi), judul konsol,
  alert maintenance/install/transfer, placeholder command, serta judul chart
  dan legend jaringan memakai terjemahan `client.power.*` / `client.console.*`.
- `style.module.css`: terminal dan chart memakai sudut `rounded-xl` serta border
  tipis dari token; input command ikut memakai surface `neutral-800` dan border
  yang sama.

## 1.2.1 (tahap 4): admin dan login

- `resources/views/layouts/admin/theme.blade.php`: kartu `.box` tidak lagi
  memakai garis atas cyan tebal, melainkan border 1px `var(--color-border)`
  dengan radius 12px. Item sidebar mendapat jarak, radius 8px, dan indikator
  aktif berupa bar 2px `var(--color-accent)` di kiri. Tombol admin memakai
  radius 8px dan varian state (success/warning/info/danger) berupa tint
  transparan; nilainya dihitung dari `colors.state` di `theme.json` lewat helper
  `$tint()`, bukan hex baru di CSS.
- `resources/views/admin/index.blade.php`: empat tombol bantuan tidak lagi
  memakai empat warna berbeda; hanya Documentation yang `btn-primary`, sisanya
  `btn-default`.
- Login: kartu putih diganti kartu gelap `var(--color-primary)` dengan border
  token, radius `2xl`, dan glow cyan halus. Halaman login mendapat gradient
  radial cyan di atas surface paling gelap saat `brand.login_background` kosong.
  Input memakai gaya gelap (bukan `light`), dan judul/label/tombol login
  diterjemahkan lewat `client.auth.*`.

## Rilis 1.2.1

- Versi tema dinaikkan ke `1.2.1` (panel base tetap `1.15.3`), README mendapat
  baris kompatibilitas 1.2.1 dan tautan unduhan/clone diarahkan ke rilis ini.
- Tombol admin: `.btn` hanya mengubah radius dan berat huruf, sedangkan
  `.btn-xs`/`.btn-sm` mempertahankan padding AdminLTE-nya (hanya radiusnya
  disesuaikan), jadi tombol kecil di tabel admin tidak ikut membesar.
- Isi rilis: token warna semantik (border, surface 950, state), sidebar dan
  topbar baru, kartu metrik + pill status di dashboard, konsol dengan kartu
  statistik ber-token, admin (kartu/sidebar/tombol) dan login gelap, serta
  terjemahan client (`client.*`) dan deskripsi activity log yang sudah diterjemahkan.

## Terjemahan client: berkas, basis data, jadwal, cadangan, jaringan, startup, pengguna

Tujuh halaman server yang masih berbahasa Inggris sekarang memakai namespace
`client.*` yang sama seperti shell, dashboard, dan konsol:

- `client.files.*`: manajer berkas (judul, direktori kosong, direktori terlalu
  besar, unggah/seret-lepas, dialog unggahan, ganti nama/pindah/izin/salin/
  arsip/unduh/hapus, aksi massal, editor berkas dan `.pteroignore`).
- `client.databases.*` dan `client.network.*`: daftar basis data, pembuatan,
  detail koneksi, rotasi kata sandi, alokasi jaringan dan catatan.
- `client.schedules.*`: daftar dan detail jadwal, cron, contoh cheatsheet,
  serta seluruh dialog tugas (aksi, payload, jeda waktu).
- `client.backups.*`: daftar cadangan, pembuatan, kunci, pemulihan, unduhan,
  dan penghapusan.
- `client.startup.*` dan `client.users.*`: pengaturan startup, variabel egg,
  daftar pengguna tambahan, undangan, dan izin akses.
- `client.common.*` ditambah `cancel`, `create`, `update`, `edit`, `delete`,
  `close`, `continue`, dan `error` agar dialog tidak lagi mencampur bahasa.

Pesan validasi Formik ikut diterjemahkan (schema dipindah ke dalam komponen
supaya bisa memakai `t`). Label "home"/"container" pada breadcrumb berkas
dibiarkan karena itu nama path, bukan teks antarmuka.
