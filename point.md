# Point Diskusi

Catatan poin diskusi dan keputusan, dari yang paling awal.

## 2026-12-05

1. **Permintaan**: membuat theme Pterodactyl memakai base NookTheme.
2. **Temuan**: repo ini sendiri adalah NookTheme 1.4.0 di atas Pterodactyl 1.15.2.
   Tema sisi panel (React) memakai `NookThemeProvider` + `resources/scripts/theme/*`,
   sedangkan halaman admin masih AdminLTE, dan CSS variable lama ada di
   `resources/scripts/assets/css/sidebar.css`.
3. **Keputusan**: membuat lapisan theme sendiri di atas base tersebut, bukan mengubah
   struktur bawaan. Semua identitas theme (nama, brand, palet, font, lebar sidebar)
   ditaruh di satu file `theme.json`.
4. **Asumsi yang diambil**: nama theme `PteroTheme` dan aksen indigo, karena nama serta
   warna brand belum ditentukan. Ubah `theme.json` untuk menggantinya.
5. **Bagaimana warna dipakai**:
   - PHP/Blade lewat `config('theme.*')` dan `ThemeManifest`.
   - CSS variable lewat `ThemeCssVariables` yang dirender `layouts/theme.blade.php`.
   - React lewat `customTheme` yang digabung ke `NookThemeProvider`.
   - Tailwind lewat `tailwind.config.js` saat build.
6. **Yang tidak diubah**: struktur folder, sistem admin (AdminLTE), dan `sidebar.css`
   (tetap jadi fallback default).
7. **Langkah setelah mengubah identitas**: edit `theme.json`, lalu `yarn build`
   untuk aset frontend dan `php artisan config:clear` jika config di-cache.

## 2026-12-05 (lanjutan)

8. **Keputusan branding**: nama theme `ZeroSix`, id `zerosix`, brand `ZeroSix`.
   Palet: aksen cyan (600 `#0891b2`), surface near-black slate
   (`#101418`, `#151a20`, `#0a0d11`), teks `#e8f0f5` / muted `#94a3b8`.
   Nilai default di `ThemeManifest` ikut disamakan.
9. **Rilis**: tag dan release memakai versi theme (`theme.json` → `version`), bukan
   versi Pterodactyl. Release pertama: tag `1.0.0` / "ZeroSix 1.0.0". Versi panel
   cukup disebut sebagai kompatibilitas di isi release.
10. **Satu sumber nilai**: `ThemeManifest::DEFAULTS` dihapus supaya palet tidak punya
   salinan di PHP. Fallback yang sah tinggal dua: `sidebar.css` (`:root` CSS) dan
   `theme/defaults.ts` (nilai non-theme NookTheme). Penjaganya:
   `tailwind.config.js` melempar error saat build kalau palet tidak lengkap, dan
   `tests/Unit/Extensions/Themes/ThemeManifestTest.php` memeriksa manifest di CI.
11. **Aset rilis**: unggah lewat integrasi GitHub diblokir (butuh file yang sudah
   di-stage di storage sesi, sedangkan file kita ada di workspace). Jalannya:
   `.github/workflows/release.yaml` membangun arsip di runner lalu melampirkannya
   dengan `gh release upload`. Packager-nya `scripts/packaging/package.py` supaya
   hasil lokal dan hasil CI sama, dan bisa diuji lokal.
12. **Verifikasi build**: `node_modules` lama dibuang, `yarn install` bersih
   berhasil, `yarn build:production` berhasil dan bundle memuat `ZeroSix` serta
   hex surface baru. `yarn tsc` masih 21 error `TS2307` `./style.module.css`
   yang sudah ada sebelumnya (perlu deklarasi module CSS kalau mau dibereskan).

## 2026-12-06

13. **Permintaan**: naikkan versi Pterodactyl dari 1.15.2 ke 1.15.3, perbarui
    README dengan instalasi ZeroSix (panel.tar.gz/panel.zip dari tag theme),
    dan sediakan release di v1.0.0.
14. **Perubahan**: `config/app.php` versi panel menjadi `1.15.3`; README dirombak
    ke alur ZeroSix; catatan perubahan baru di `changes/2026-12-06-pterodactyl-1.15.3.md`.
15. **Rilis**: tag/release tetap memakai versi theme `1.0.0`; kompatibilitas
    release diperbarui ke Pterodactyl 1.15.3.
16. **Koreksi**: naik versi tadi baru sebatas string `config/app.php`; karena
    ZeroSix dibangun langsung di atas base Pterodactyl/NookTheme, kode basisnya
    ikut disamakan dengan upstream `release/v1.15.3` (fetch `pterodactyl/panel`,
    bandingkan dengan tag v1.15.2/v1.15.3). Base backend ternyata persis v1.15.2,
    jadi delta 1.15.3 cuma tiga commit: `DatabaseRepository` (query host yang rapi
    + wildcard `GRANT` yang di-escape), test integrasi barunya, dan link README.
    File frontend yang beda semuanya milik lapisan theme, jadi tidak diubah.
17. **Permintaan lanjutan**: perbarui deskripsi repo GitHub ke 1.15.3, hapus sisa
    `fork-version` NookTheme di `config/app.php`, dan siapkan riwayat upstream agar
    sinkronisasi berikutnya bisa di-merge dengan `git`.
18. **Keputusan riwayat**: repo ini hasil import NookTheme sebagai satu commit,
    jadi riwayatnya tidak berhubungan dengan upstream. Solusinya fetch penuh
    `pterodactyl/panel`, lalu gabung sekali dengan
    `git merge -s ours --allow-unrelated-histories pterodactyl/release/v1.15.3`.
    Tree hasil merge tetap sama dengan tree kita (theme tetap utuh), tapi merge
    commit-nya menyatukan riwayat; tag/release berikutnya bisa di-merge normal.

## 2026-12-06 (lanjutan)

19. **Permintaan**: kerjakan seluruh daftar follow-up pasca sinkronisasi base
    panel dan rilis 1.0.0.
20. **Rilis diperkuat**: `scripts/packaging/verify.py` memeriksa isi arsip
    (versi theme = tag, versi panel di `config/app.php` = `theme.json`
    `pterodactyl`, tidak ada `fork-version`, tidak ada catatan pengembangan,
    file runtime lengkap). Workflow rilis menjalankannya sebelum unggah,
    menyerialkan run per rilis (`concurrency`), dan hanya mengunggah kalau
    digest aset berbeda, jadi perpindahan tag tidak lagi saling menimpa.
21. **CI akhirnya jalan**: `ci.yaml` dan `build.yaml` hanya memicu PR ke
    `1.0-develop` yang tidak ada di fork ini, jadi selama ini tidak pernah
    jalan. Sekarang memicu `main`; job test menambahkan `php -l` untuk seluruh
    file PHP sebelum phpunit. `yarn tsc` juga sudah 0 error (21 error `TS2307`
    berasal dari `globals.d.ts` yang modul, sehingga deklarasi wildcard-nya tidak
    berlaku; deklarasi aset dipindah ke `resources/scripts/assets.d.ts`).
22. **Arsip ramping**: packager tidak lagi membawa `point.md`, `AGENTS.md`,
    `changes/`, `tests/`, `scripts/`, `.github/`; `.gitattributes` menyamakan
    perilaku `git archive`.
23. **Metadata kompatibilitas**: `theme.json` menyimpan `"pterodactyl": "1.15.3"`,
    dibaca `config('theme.pterodactyl')` dan `themeManifest.pterodactyl`,
    diperiksa `ThemeManifestTest` terhadap `config('app.version')`. README kini
    memakai tabel kompatibilitas.
24. **Kontras palet**: `ThemePaletteContrastTest` memeriksa pasangan warna yang
    dipakai panel terhadap WCAG AA (4.5:1). Palet sekarang lolos; paling rendah
    `primary.600` di `black` = 5.29:1.
25. **Lisensi**: `NOTICE.md` menyatakan file mana MIT (panel Pterodactyl) dan
    mana GPLv3 (lapisan theme), ditautkan dari README.
26. **Admin**: `layouts/admin/theme.blade.php` mewarnai header/sidebar/footer
    AdminLTE dari `theme.json`; area konten sengaja tetap terang agar tabel dan
    form AdminLTE tetap terbaca. Halaman login belum di-theme.
27. **Sinkronisasi upstream**: `scripts/upstream/sync.sh` + `last-sync`
    (base `release/v1.15.3`) membandingkan dengan tag upstream terbaru dan hanya
    menampilkan file yang bukan milik theme; langkahnya didokumentasikan di
    CONTRIBUTING.md dan README.
28. **Verifikasi**: PHP 8.3 statis dipasang di `/tmp` (tanpa root) dan
    `composer install --ignore-platform-req=ext-sodium` dijalankan, jadi lint,
    php-cs-fixer dan phpunit Unit bisa dicek lokal: 97 test lolos.
29. **CI pertama**: run Tests langsung gagal di langkah php-cs-fixer lama;
    penyebabnya 4 file (format saja) — `ThemeManifest`, dua test theme, dan
    `AccountControllerTest` dari sync 1.15.3. Setelah dirapikan, run Tests dan
    Build untuk `main` hijau, termasuk lint PHP dan test integrasi.
30. **Rilis ulang 1.0.0**: tag digeser ke commit baru supaya arsip rilis dibuat
    ulang oleh pipeline baru — verifikasi lolos, arsip bersih tanpa catatan
    pengembangan (1.90 MB / 2.43 MB).
31. **Isi release**: body `1.0.0` masih teks lama (NookTheme 1.4.0, instal lama,
    tanpa metadata/administrasi/lisensi), padahal arsipnya sudah dibuat ulang.
    Body diperbarui agar sama dengan README: tabel kompatibilitas dari
    `theme.json`, langkah instal `panel.tar.gz`/`panel.zip`, from source,
    rebranding `APP_NAME`, sinkronisasi upstream, dan tautan `NOTICE.md`.
32. **Kredit**: semua kredit contributor diganti `reski232121`: `composer.json`
    hanya punya satu author, README/NOTICE/release body menyebut pemelihara
    `reski232121`. `LICENSE.md` tidak diubah karena teks copyright Pterodactyl
    wajib ikut saat kode MIT didistribusikan; README dan NOTICE tetap menunjuk
    ke file itu. Daftar contributor di halaman GitHub tidak bisa diubah dari
    repo karena dihitung dari author commit.
33. **118 contributor**: angkanya berasal dari 4.774 commit upstream
    Pterodactyl yang dulu dijadikan leluhur `main` oleh merge `-s ours`.
    Keputusan: riwayat `main` ditulis ulang linear di atas commit pra-merge
    (20 commit, satu author `reski232121`, tree tetap sama persis; cadangan di
    branch lokal `backup-before-rewrite`). Konsekuensinya merge upstream tidak
    bisa lagi normal: rilis upstream diterapkan sebagai patch
    (`sync.sh --patch` + `git apply --3way`), karena merge akan membawa lagi
    commit/author upstream dan jumlah contributor naik lagi. `main`
    di-force-update dan tag `1.0.0` digeser ke commit baru.
34. **Penjaga CI**: `scripts/upstream/check-history.sh` gagal kalau ada commit
    yang author-nya bukan `reski232121`, ada merge commit, atau (di clone yang
    punya remote upstream) tag `pterodactyl/*` jadi leluhur. Job `History` di
    `ci.yaml` memeriksa seluruh riwayat (`fetch-depth: 0`). Patch upstream
    tetap lolos karena commit hasil patch berauthor sini dan hanya satu parent.
35. **Rapikan admin theme**: selector dibatasi ke komponen AdminLTE yang
    memang dipakai admin (header, sidebar flat, footer, content header, box dan
    tabel, form, tab, tombol, modal, pagination, progress); treeview, user panel,
    well/callout, select2, heading/legend di box body, serta override
    `.box.box-primary` dan `.box-header.with-border` yang duplikat dibuang.
    `layouts/theme.blade.php` hanya merender properti `html:root`, jadi tidak ada
    selector yang tumpang tindih. Contributor tetap 1 (`reski232121`).
36. **Scope admin palette + test**: `.content-wrapper` dan
    `.content-wrapper .content` tadinya dideklarasikan dua kali (blok surface
    dan blok warna teks); sekarang digabung jadi satu blok surface, dan selector
    `html` mentah dihapus supaya semua aturan diawali `body.skin-blue`.
    `tests/Unit/Extensions/Themes/AdminThemeScopeTest.php` menjaga empat hal:
    setiap selector ter-scope `body.skin-blue`, tidak ada selector dobel, hanya
    skin `skin-blue` yang dipakai (palette maupun layout admin), dan palette
    tidak mengulang variabel `:root` milik `layouts/theme.blade.php`.
37. **Tag 1.0.0 digeser**: tag dipindah dari `026399c7b` ke `8164e58a5` (lokal
    dan ref remote) supaya rilis memuat palette admin yang sudah dirapikan dan
    unit test scope baru. Workflow `Release` jalan dari tag push dan satu
    `workflow_dispatch` (`tag=1.0.0`); keduanya sukses dan menaruh ulang
    `panel.tar.gz`/`panel.zip`. Isi arsip dicek ulang: aturan surface
    `.content-wrapper` sudah satu blok, tanpa selector `html` mentah. Halaman
    repo masih menampilkan 118 contributor (cache GitHub), sementara API, graph,
    dan data graph hanya berisi `reski232121` dengan 26 commit.
38. **Fitur 1.1.0 (acc 2,3,4,5,6,9)**: branding dari `theme.json`
    (`brand.logo/favicon/login_background`) dipakai header admin, login, favicon,
    dan halaman 503 baru; bahasa Indonesia di `resources/lang/id` dengan pemilih
    bahasa di akun (`PUT /api/client/account/language`, `i18n.ts` mengikuti
    bahasa akun); announcement banner dengan tabel `announcements`, CRUD admin,
    dan tombol tutup per browser; widget ringkasan resource di dashboard; halaman
    audit `/admin/activity` read-only dengan deskripsi aktivitas yang mengikuti
    bahasa. Semua tanpa Blueprint. Versi tema naik ke `1.1.0`.
39. **Hemat request dashboard**: `serverResourceStore` membagi satu polling per
    server ke semua komponen (`ServerRow` + ringkasan dashboard) dengan
    ref-count. Sebelumnya widget memanggil `/resources` sendiri sehingga setiap
    server di-poll dua kali per interval. Polling berhenti saat subscriber
    terakhir lepas; test jest baru menjaga dedupe, timer, dan cache.
40. **Polling ikut viewport**: baris dashboard memasang `IntersectionObserver`
    dan hanya berlangganan resource selama terlihat; ringkasan memakai
    langganan dinamis ke server yang sedang di-poll sehingga tidak menambah
    request. Test jest baru mencakup observer dan langganan dinamis.
41. **Fix binding announcement**: log produksi menunjukkan query `where uuid = 1`
    karena base model panel default-nya UUID. `Announcement::getRouteKeyName()`
    sekarang `id`, ditambah test regresi.
42. **Rilis 1.1.1**: versi theme.json dinaikkan, README diarahkan ke 1.1.1, tag
    `1.1.1` dibuat dari commit yang memuat fix binding announcement, dan workflow
    Release membangun arsip panel.
43. **1.2.1 tahap 1**: token warna semantik (border, surface 950, state) masuk
    `theme.json` + CSS variables + Tailwind; sidebar client dirapikan (ikon 20px,
    bar cyan aktif); label client dan halaman akun diterjemahkan lewat namespace
    `strings`; activity log memakai `ActivityDescription` sehingga tidak lagi
    menampilkan key mentah.
44. **1.2.1 tahap 2**: ringkasan dashboard jadi 4 kartu metrik sejajar dengan
    meter tipis ber-token state; bar status merah di baris server diganti pill
    status berwarna beserta label `client.status.*`.
45. **1.2.1 tahap 3**: batas Unlimited di baris server diterjemahkan; konsol
    dirapikan (kartu statistik tanpa strip tepi, titik status ber-token state,
    terminal/chart rounded + border token) dan teks konsol/power/chart
    diterjemahkan lewat `client.console.*` dan `client.power.*`.
46. **1.2.1 tahap 4**: admin dirapikan (kartu border token + radius, sidebar
    dengan bar aksen aktif, tombol state tint, overview tanpa empat warna),
    login jadi kartu gelap dengan glow cyan dan input gelap, teks login
    diterjemahkan lewat `client.auth.*`.
47. **Rilis 1.2.1**: padding `.btn-xs`/`.btn-sm` admin dikembalikan ke AdminLTE
    (hanya radius yang diubah), versi theme.json naik ke 1.2.1, README diarahkan
    ke 1.2.1, lalu tag + arsip rilis dibuat dari commit ini.
48. **Terjemahan client lanjutan**: files, databases, schedules, backups,
    network, startup, dan users memakai `client.*`; `client.common.*` diperluas;
    pesan validasi Formik ikut diterjemahkan.
49. **Segarkan arsip 1.2.1**: versi tetap `1.2.1`, tag `1.2.1` dipindah
    (fast-forward) ke commit terjemahan `76f1d625a`, lalu workflow `Release`
    (`run 47794791475`) membangun ulang `panel.tar.gz`/`panel.zip` dan
    menimpanya di rilis. `verify.py --tag 1.2.1` lolos dan arsip memuat grup
    `client.*` di `resources/lang/id/strings.php`.
50. **Fix key mentah client**: halaman client live menampilkan key mentah
    (`client.*`/`CLIENT.*`) karena render sebelum bundel locale `strings`
    siap. `i18n.ts` sekarang memuat `ns: ['strings']` + `defaultNS`, dan
    `index.tsx` menunggu `i18n.init()` sebelum render. tsc, lint, jest, dan
    build lulus.
51. **Segarkan arsip 1.2.1 (kedua)**: tag `1.2.1` dipindah (fast-forward)
    ke `983c469d1` (fix i18n); workflow `Release` (run `47798059291`)
    sukses dan menimpa `panel.tar.gz`/`panel.zip` di rilis. Versi tetap
    `1.2.1`.

52. **Fix checkbox announcement**: checkbox “Show this announcement” tidak menampilkan centang karena struktur markup tidak cocok dengan CSS checkbox kustom (input di dalam label, sedangkan selector mengharapkan input + label saudara). Diubah ke struktur `checkbox checkbox-primary` dengan input lalu label (index + view). Versi tetap 1.2.1.

53. **Segarkan arsip 1.2.1 (ketiga)**: tag `1.2.1` dipindah (fast-forward) ke `2a110501a` (fix checkbox announcement); workflow `Release` (run `47802540750`) sukses dan menimpa `panel.tar.gz`/`panel.zip` di rilis. Versi tetap `1.2.1`.

54. **Screenshot README ZeroSix**: gambar hero dan tiga tangkapan layar di `README.md` (sebelumnya tautan imgur bertema Nook) diganti ke tangkapan layar ZeroSix yang disimpan di `.github/assets/screenshots/`. Versi tetap `1.2.1`, tidak ada perubahan kode.

55. **Screenshot README diambil ulang**: tangkapan layar ZeroSix di `.github/assets/screenshots/` diambil ulang dari panel live setelah branding berganti dari "RyuCloud Hosting" ke "ZeroSix". Versi tetap `1.2.1`.

56. **Batch addon 1.2.1**: user menyetujui 14 addon (1–7, 9, 10, 12–15). Ditambahkan theme override panel, language switcher navbar, dismiss announcement per user, halaman 404/500 bertema, favicon/theme-color, widget resource live dashboard, notes & tags server, email bertema, filter/export activity log, subdomain manager + Cloudflare opsional, backup scheduler UI, Discord webhook, dan granular admin role. Semua lewat migration/route terpisah; versi tetap `1.2.1`. Detail di `changes/2026-12-08-addons-v1.2.1.md`.

57. **Segarkan arsip 1.2.1 (keempat) untuk batch addon**: tag `1.2.1` dipindah (force) dari `2a110501a` ke `a47ca15a2` (commit addon + fix phpstan) lewat GitHub API, lalu workflow `Release` dijalankan (`run 48028637880` dari push tag dan `run 48028689063` dari dispatch) dan menimpa `panel.tar.gz`/`panel.zip` di rilis. Versi tetap `1.2.1`. Arsip diverifikasi: sha256 `2adebe9f…8ba818` sama dengan digest aset rilis dan berisi `ThemeController`, `SubdomainController`, `BackupScheduleController`, `AnnouncementDismissalController`, `EnforceAdminRole`, `DiscordWebhookListener`, `SubdomainService`, `ServerUsageWidget`, `config/admin_roles.php`, `config/webhook.php`, serta tiga migration baru.

58. **Redesign UI bawaan Pterodactyl**: user meminta seluruh tampilan bawaan Pterodactyl disatukan dengan ZeroSix (contoh: tombol `Start`/`Restart`/`Stop` di console client yang masih biru/abu/merah Bootstrap). Semua elemen bersama client (tombol, input, select, dialog, dropdown, alert, message box, progress bar, spinner, sub-navigation, screen block, kartu) dipindah ke token theme (`primary`, `surface`, `state`, `border`), warna status memakai tint transparan, dan kartu memakai border hairline + radius `xl`. Di sisi admin, `layouts/admin/theme.blade.php` diperluas untuk alert, label/badge, select2, dropdown menu, checkbox/radio, callout, well, `code`/`pre`, `.text-green`/`.text-danger`, `.btn.active`, dan SweetAlert. Tanpa perubahan struktur/route/logika; versi tetap `1.2.1`. Detail di `changes/2026-12-08-ui-parity.md`.

59. **Perbarui teks rilis 1.2.1**: body rilis GitHub masih menulis "No database changes from 1.1.x" dan panduan upgrade tanpa migrate, padahal batch addon menambah tiga migration. Body rilis diganti (versi tetap `1.2.1`, tag tidak dipindah) agar memuat bagian `### Addons` (13 addon), tabel kompatibilitas, dan langkah `php artisan migrate --force` di panduan upgrade, plus catatan bahwa migrasi itu wajib, bukan opsional. Aset `panel.tar.gz`/`panel.zip` tidak berubah.

60. **Segarkan arsip 1.2.1 (kelima) untuk redesign UI**: tag `1.2.1` digeser (force) dari `a47ca15a2` ke `e90e43f0c` lewat GitHub API; push tag otomatis menjalankan workflow `Release` (`run 48043951118`, event push, `head_sha` `e90e43f0c`, conclusion `success`) tanpa perlu dispatch manual. Aset rilis tertimpa: `panel.tar.gz` sha256 `832ccd0d…3ed6e0` (1.944.032 byte) dan `panel.zip` sha256 `fb9469b3…15fd` (2.506.808 byte), keduanya cocok dengan digest GitHub. Versi tetap `1.2.1`. Isi arsip diverifikasi: 35 file yang berubah antara `a47ca15a2..e90e43f0c` byte-identik dengan commit, `resources/scripts` 321 file, `theme.json` versi `1.2.1`, tiga migration addon masih ada, dan bundel `public/assets` memuat token theme. Hanya `point.md`/`changes/` yang absen karena memang `export-ignore`.

61. **Fix migration `announcement_dismissals` (errno 150)**: `php artisan migrate` di panel user gagal di `2026_12_08_000000_create_announcement_dismissals_table` dengan `SQLSTATE[HY000]: General error: 1005 ... Foreign key constraint is incorrectly formed`. Penyebab: `users.id` di Pterodactyl dibuat dengan `$table->increments('id')` (int unsigned), sedangkan `$table->foreignId('user_id')` menghasilkan bigint unsigned, jadi tipe FK tidak cocok. Diganti menjadi `unsignedInteger('user_id')` + `$table->foreign('user_id')...`, sementara `announcement_id` tetap `foreignId` karena `announcements.id` memang `$table->id()` (bigint unsigned). Dicek lewat kompilasi grammar MySQL: kolom kini `user_id int unsigned not null`. Tabel tidak sempat dibuat saat gagal, jadi tinggal jalankan `php artisan migrate` lagi.

62. **Repair sisa tabel `announcement_dismissals` setelah migrasi gagal**: percobaan migrate pertama gagal di `ALTER TABLE ... ADD FOREIGN KEY` (errno 150), tetapi `CREATE TABLE`-nya sudah jalan karena DDL MySQL tidak transaksional, jadi tabel tertinggal dalam keadaan setengah jadi (`user_id` bigint, tanpa unique index/FK user). Migrate berikutnya lalu gagal `1050 Table already exists`. Perbaikannya: hapus tabel sisa itu (masih kosong, migrasi belum pernah tercatat di tabel `migrations`), lalu `php artisan migrate --force`. Kode migrasi di repo sudah benar (`unsignedInteger`), jadi tidak ada perubahan kode untuk kasus ini; langkah repair dicatat di `changes/2026-12-08-addons-v1.2.1.md`.

63. **Perbaiki CI merah di `main`**: workflow `Build` gagal di `yarn lint` karena 8 error Prettier, dan `Tests` gagal di `AdminThemeScopeTest::testNoSelectorIsDeclaredTwice` karena 5 selector CSS dideklarasikan dua kali. Formatting dibereskan dengan `eslint --fix` (glob harus dikutip `"./resources/scripts/**/*.{ts,tsx}"` supaya ESLint yang mengekspansi; kalau tidak, shell bash hanya mengirim sebagian file dan error terlewat). Selector duplikat digabung: aturan `select2-selection__choice` jadi satu blok (warna teks dipindah ke blok yang sama), dan blok bersama callout slim dipecah jadi lima aturan mandiri (`default`, `info`, `danger`, `warning`, `success`) yang masing-masing lengkap. `yarn lint`, `phpunit tests/Unit` (132 tes), dan `view:cache` lulus.

64. **Bug key mentah saat bahasa Indonesia (locale `id+en`)**: di panel live, dashboard dengan bahasa `id` menampilkan `client.dashboard.showing_your_servers` dan key `client.*` lain. Penyebab: i18next meminta bahasa aktif + fallback dalam satu request (`locale=id+en`), sedangkan `LocaleRequest` hanya menerima `/^[a-z][a-z]$/` sehingga request dijawab redirect 302 dan tidak ada terjemahan yang dimuat. Diperbaiki di sisi server: aturan locale menerima hingga tiga kode dua huruf digabung `+`, dan `LocaleController` memecah `+` lalu mengembalikan satu entri per bahasa (`{"id":…,"en":…}`). Tanpa rebuild frontend. Diverifikasi lokal: `id+en` → 200 berisi kedua bahasa, `id+en+fr+de` ditolak, `phpunit tests/Unit` 132 lulus. Detail di `changes/2026-12-08-locale-fallback.md`.

65. **Segarkan arsip 1.2.1 (keenam) untuk fix locale**: tag `1.2.1` digeser (force) dari `529d5a00d` ke `dc131833c`; push tag otomatis menjalankan workflow `Release` (`run 48053081413`, conclusion `success`). Aset tertimpa: `panel.tar.gz` sha256 `80a9bcef…a3ad` (1.944.652 byte) dan `panel.zip` sha256 `ae93f687…1b83` (2.507.196 byte), keduanya sama dengan digest GitHub. Versi tetap `1.2.1`. Isi dicek: 11 file non-dokumen yang berubah di rentang `529d5a00d..dc131833c` byte-identik dengan commit (termasuk `LocaleRequest.php` dan `LocaleController.php`), 1.385 file di tar maupun zip, hanya `point.md`/`changes/` yang dikecualikan sesuai `export-ignore`.

66. **Panel admin selalu berbahasa Inggris**: user memilih opsi (1) dari dua opsi yang dibahas — admin tidak ikut bahasa akun. `LanguageMiddleware` sekarang me-resolve locale lewat `resolveLocale()`: request `admin`/`admin/*` memakai `config('app.locale')` (`en`), area client tetap memakai `users.language`, jadi language switcher tetap berlaku untuk panel client dan preferensi akun tidak berubah. Ditambahkan dua tes unit admin (user `id` dan guest → `en`) serta stub `Request::is()` pada dua tes lama; `README.md` bagian Language diperbarui. Versi tetap `1.2.1`. Detail di `changes/2026-12-08-admin-language.md`.

67. **Segarkan arsip 1.2.1 (ketujuh) untuk fix bahasa admin**: tag `1.2.1` digeser (force) dari `dc131833c` ke `9c67acf28`; push tag otomatis menjalankan workflow `Release` (`run 48316109891`, event push, `head_branch` `1.2.1`, conclusion `success`). Aset tertimpa: `panel.tar.gz` sha256 `2a04a190…429e` (1.944.732 byte) dan `panel.zip` sha256 `d517eddb…533d` (2.507.430 byte), keduanya sama dengan digest GitHub. Versi tetap `1.2.1`. Isi dicek: 1.385 file di tar dan zip, `LanguageMiddleware.php` (dengan `resolveLocale()`), `README.md`, dan `theme.json` (`1.2.1`) byte-identik dengan commit `9c67acf28`, sedangkan `tests/`, `point.md`, dan `changes/` memang dikecualikan oleh packaging. Detail di `changes/2026-12-09-release-1.2.1-refresh-7.md`.

68. **Tiga addon pihak ketiga digabung**: user memilih "semua yang belum ada, apa adanya" dari repo `reski232121/addon`. Tiga addon masuk: SFTP-Alias (kolom `nodes.sftp_alias`, field admin, opsi CLI, transformer client), Config Editor (tabel `config_files`, panel admin di view egg, route client `/files/configs`, editor properties/ini/env/json/cfg/yml), dan Automatic phpMyAdmin (tabel `automatic_phpmyadmin`, halaman admin, permission `database.view_on_phpmyadmin`, endpoint `get-token`, tombol di baris database client). Tiga addon lain dilewati karena ZeroSix sudah punya padanannya (Node Maintenance, Automatic Backup, Discord Notifications). Addon asli menulis file tanpa batas path, jadi ditambahkan `ConfigFile::isAllowedPath()` dan daftar tipe yang diizinkan, plus tes unit. Tiga migration asli phpMyAdmin digabung menjadi satu yang bersih. Versi tetap `1.2.1`; tag dan arsip rilis belum diubah. Detail di `changes/2026-12-09-addons-sftp-alias-config-editor-phpmyadmin.md`.

69. **Audit log get-token dan panel Config Editor di egg baru**: endpoint `get-token` phpMyAdmin sekarang menolak user tanpa permission `database.read` atau `database.update` (selain `database.view_password`), lalu mencatat event `server:database.view-on-phpmyadmin` ke activity log dengan nama database. Label event ditambahkan di locale `en` dan `id`. Panel "Config Editor Files" juga ditambahkan di `admin/eggs/new.blade.php` memakai alur `EggController::store` yang sudah ada, jadi pembuatan egg baru bisa langsung mengisi daftar file config. Versi tetap `1.2.1`. Detail di `changes/2026-12-09-addons-sftp-alias-config-editor-phpmyadmin.md`.

70. **Pengerasan endpoint get-token phpMyAdmin**: endpoint yang mengembalikan sandi database terenkripsi sekarang menolak entri phpMyAdmin yang tidak lengkap, URL non-HTTPS, dan key/IV lemah lewat `AutomaticPhpMyAdmin::isReadyForToken()`. Penyimpanan entri admin juga divalidasi: URL wajib `https://`, cookie name/domain dibatasi, dan key/IV wajib 16 karakter dengan minimal tiga jenis karakter serta bukan placeholder (aturan dipusatkan di `AutomaticPhpMyAdminFormRequest`). Halaman admin diberi teks bantuan bahwa nilai key/IV harus sama dengan `token.php`. Ditambah 5 tes unit model. Versi tetap `1.2.1`. Detail di `changes/2026-12-09-addons-sftp-alias-config-editor-phpmyadmin.md`.

71. **Tiga addon yang dulu dilewati akhirnya digabung**: user minta Node Maintenance, Automatic Backup, dan Discord Notifications karena berbeda dari fitur panel. Node Maintenance: badge "Under Maintenance" di sebelah nama server pada halaman console (blokir route dan layar konflik sudah ada). Automatic Backup: migration `backups.is_automatic`, `AutomaticBackupSettings` + `config/backup.php`, `AutomaticBackupService` (satu backup per server per hari, retensi hari/minggu/bulan, backup terbaru selalu disimpan, backup user tidak pernah dihapus untuk ruang), command `p:backups:auto` terjadwal, halaman admin `/admin/backup`, daftar `automatic_backups` di meta API dengan larangan delete/lock, dan bagian terpisah di halaman backup client (unduh/pulihkan saja). Database backup tidak ikut karena panel belum punya fitur itu. Discord Notifications: kolom `servers.webhook_url` (webhook per server menimpa webhook panel), `DiscordWebhookService` hanya menerima URL Discord (cegah SSRF), buang field/event sensitif, timeout 4 detik, middleware `NotifyDiscordOfAdminAction` untuk aksi admin yang bisa dimatikan, dan field username/author/color di Advanced settings. Versi tetap `1.2.1`. Detail di `changes/2026-12-09-node-maintenance-auto-backup-discord-and-real-ip.md`.

72. **IP asli di activity log**: semua baris menampilkan `127.0.0.1` karena panel di belakang reverse proxy. `config/trustedproxy.php` sebelumnya tidak dipakai middleware mana pun. Sekarang ada `app/Http/Middleware/TrustProxies.php` yang membaca config itu dan dipasang di stack global; saat `TRUSTED_PROXIES` kosong, loopback dan rentang privat dipercaya sehingga `X-Forwarded-For` dipakai. `AuditLog` memakai alamat request yang sama. Untuk Cloudflare, isi `TRUSTED_PROXIES` dengan rentang Cloudflare.

73. **Webhook Discord disembunyikan dari subuser dan divalidasi di application API**: `ServerTransformer` sekarang mengirim `webhook_url` sebagai `null` bila user bukan pemilik server, jadi subuser tidak bisa membaca URL rahasia itu. `SettingsController::rename` hanya mengizinkan pemilik mengganti webhook; subuser dengan izin `settings.rename` tetap mempertahankan nilai lama. Di frontend, `Server` mendapat field `isOwner` (dari `server_owner`), kolom webhook di `RenameServerBox` hanya tampil untuk pemilik, dan `renameServer` tidak mengirim `webhook_url` bila pemanggil tidak memberi nilai. Application API `StoreServerRequest` dan `UpdateServerDetailsRequest` sekarang menerima `webhook_url` dengan aturan `ValidDiscordWebhookUrl`; update tanpa field itu mempertahankan URL lama (sebelumnya setiap update detail mengosongkannya). Versi tetap `1.2.1`. Detail di `changes/2026-12-09-hide-webhook-from-subusers.md`.

74. **Tes webhook dan perbaikan update details**: user minta tes untuk perubahan webhook. Ditambah `ServerWebhookVisibilityTest` (pemilik menerima URL, subuser menerima `null` di detail dan daftar server) dan `ServerWebhookValidationTest` (create dan update details menolak URL bukan Discord dengan 422 pada field `webhook_url`, create menyimpan URL valid, update tanpa field mempertahankan URL lama). Tes update menemukan bug lain: `DetailsModificationService` selalu menulis `tags`/`notes`, sehingga update tanpa `tags` menyimpan `[]` dan gagal validasi model (500). Sekarang service hanya menulis field yang ada di request; aturan model `tags` menjadi `nullable|array` sesuai kolom JSON, dan `ServerDetailsFormRequest` tetap memakai aturan string untuk form admin yang dikonversi service. Dijalankan dengan `SKIP_MIGRATIONS=1`: 5 tes baru lulus (19 assertion), 27 tes terkait lain juga lulus. Versi tetap `1.2.1`.

75. **Tag release 1.2.1 digeser ke `640f40572`**: tag `1.2.1` dipindah dari `9c67acf` ke commit tes webhook, lalu workflow `Release` membangun ulang dan mengunggah `panel.tar.gz` (sha256 `14bd708940007a039e1fc137e01f30ccc636ec5cb38af95e43660790d3ecd6eb`) dan `panel.zip` (sha256 `43233989a564f520f32f1d67ee8485758d46260b4f585eaff7460fa46e2e04cf`). Isi arsip sudah dicek memuat `ValidDiscordWebhookUrl` dan `webhook_url` null untuk non-owner.

76. **Catatan rilis webhook**: body release `1.2.1` belum menyebut perbaikan webhook. Ditambah bagian **Security** di awal "What changed": subuser tidak lagi melihat `webhook_url`, hanya pemilik yang bisa menggantinya, application API menolak URL bukan Discord saat create dan update, dan update tanpa field itu mempertahankan URL lama. Tidak ada kode yang berubah; tag dan arsip tetap sama. Detail di `changes/2026-12-09-release-notes-webhook.md`.

77. **Audit panel live (`panel.ryucloud.web.id`)**: user minta cek seluruh addon karena menemukan banyak bug dan UI bawaan Pterodactyl. Panel dibuka dengan akun `admin` pada lebar 1440 px; 30 halaman admin dan client diambil screenshot dan diperiksa. Temuan kritis: bahasa Indonesia di client menampilkan key mentah karena `i18n.ts` memakai `fallbackLng: 'en'` sehingga request locale menjadi `id+en` dan ditolak `LocaleRequest` (302); footer login masih `© 2015 - 2026 Pterodactyl Software`; akun admin memakai sandi `admin`; reCAPTCHA masih key bawaan. UI bawaan yang tersisa: empty state Backups/Databases/Schedules tanpa kartu, ilustrasi 404 bawaan, kartu owner/node abu-abu di admin server view, dua info-box hijau di node view, tombol bantuan ke situs Pterodactyl, input file bawaan browser, tombol Edit biru vs hijau outline, kotak IMPORTANT tanpa tautan di phpMyAdmin, tahun dobel `© 2026 - 2026`, dan grafik Network tanpa label. Addon yang terbukti jalan: theme settings, notes/tags, activity log filter + export CSV, subdomain, backup schedule, admin role, SFTP alias, config editor, IP asli. Belum diuji: announcement dismiss, email, kirim webhook Discord, tombol phpMyAdmin, webhook tersembunyi untuk subuser, badge maintenance. Belum ada kode yang diubah; detail di `changes/2026-12-09-live-panel-audit.md`.

78. **Perbaikan semua temuan audit**: akar bug bahasa ternyata PHP membaca `+` pada query `locale=id+en` sebagai spasi, jadi `LocaleRequest` dan `LocaleController` sekarang menerima/memecah `+` maupun spasi. Footer login, footer client, dan footer admin memakai brand theme serta tidak lagi menampilkan tahun dobel; key `copyright` di locale `en`/`id` menjadi `© :year ZeroSix`. Sisa UI bawaan dibereskan: `.small-box` dan `.info-box` AdminLTE, `.field-required`, input file browser, tombol "Update Egg" dan aksi utama lain ke `btn-primary`, tombol bantuan admin ke repo theme, kotak IMPORTANT phpMyAdmin diganti catatan `token.php`, pesan tabel kosong Mounts dan phpMyAdmin, placeholder SFTP alias, ilustrasi 404/error baru, atribut `lang`, label Inbound/Outbound pada grafik Network, dan meter merah pada kartu "Visible" dihapus. Empty state client baru (`EmptyState.tsx`) dipakai di Backups, Databases, dan Schedules. Versi tetap `1.2.1`. Pemeriksaan: `php -l`, `view:cache`, `tsc --noEmit`, `eslint` lulus; phpunit butuh MySQL dan tidak dijalankan. Detail di `changes/2026-12-09-audit-fixes.md`.

79. **Build frontend dan rilis ulang 1.2.1**: `yarn build:production` lulus (webpack compiled successfully, 34,45 detik, tanpa error). Tag `1.2.1` digeser dari `640f40572` ke `575e7b72` (commit perbaikan audit); workflow `Release` (`run 48385315939`, event push, `head_branch` `1.2.1`) selesai `success`. Aset baru: `panel.tar.gz` sha256 `8a53f5e82598c56e63122746cd6bd2d948d3fd0235eb4fef2163781fb82d9c3c` (1.972.016 byte) dan `panel.zip` sha256 `7c69975b8314f0a5f88b68e8e8f9697e2cad8c3268db9281cc36b2a3ab75d5fe` (2.557.515 byte). Isi `panel.tar.gz` sudah dicek: 1.426 entri, `LocaleController` memakai `preg_split('/[\s+]+/')`, `EmptyState.tsx` ada, `theme.json` tetap `1.2.1`.

80. **Lengkapi dua bagian addon yang belum masuk**: (a) backup database otomatis
    dibuat sebagai fitur ZeroSix sendiri karena addon aslinya bergantung pada
    tabel/service backup database yang tidak ada di panel — tabel
    `database_backups`, `DatabaseBackupService` (mysqldump di host panel,
    kredensial lewat file opsi sementara `0600`, file dump `0640`),
    `AutomaticDatabaseBackupService` (satu dump per database per hari dengan
    retensi hari/minggu/bulan), command `p:dbbackups:auto`, pengaturan kedua di
    `/admin/backup`, serta daftar dan unduhan di halaman Databases client
    (unduh butuh `database.view_password`); (b) teks embed Discord kini bisa
    diatur di `Settings -> Discord`: template judul activity dan aksi admin plus
    tabel `discord_embed_messages` untuk teks per event dengan placeholder
    `:event`, `:server`, `:actor`, `:description`, `:action`. Kotak Discord di
    halaman Advanced dipindah ke halaman baru. Versi tetap `1.2.1`; tag dan
    arsip rilis belum diubah. Pemeriksaan: `php -l`, `view:cache`, `route:list`,
    `tsc`, `eslint`, dan `yarn build:production` lulus; panel live dan
    `mysqldump` sungguhan belum diuji. Detail di
    `changes/2026-12-10-database-backup-and-discord-embed-text.md`.
