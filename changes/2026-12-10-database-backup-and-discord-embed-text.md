# Backup database otomatis dan teks embed Discord

Tanggal: 2026-12-10
Versi theme: `1.2.1` (tidak naik)

Dua bagian addon dari repo `reski232121/addon` yang sebelumnya belum masuk ke
ZeroSix sekarang dilengkapi. Tag dan arsip rilis belum diubah.

## 1. Backup database otomatis

Addon `automatic-backup` versi "With Database Backup" memakai tabel
`database_backups` dan service dari addon backup database lain, dan keduanya
tidak ada di ZeroSix. Jadi fitur ini dibuat sebagai bagian ZeroSix sendiri.

### Cara kerja

- Tabel baru `database_backups` (migration
  `2026_12_10_000001_create_database_backups_table.php`): `server_id`,
  `database_id`, nama, nama file, ukuran, status, dan waktu. Foreign key
  cascade ke `servers` dan `databases`.
- `DatabaseBackupService` menjalankan `mysqldump` di host panel untuk satu
  database: `--single-transaction`, `--quick`, `--skip-lock-tables`,
  `--no-tablespaces`, `--default-character-set=utf8mb4`.
- Kredensial tidak pernah masuk daftar proses: service menulis file opsi
  sementara dengan mode `0600`, memakainya lewat `--defaults-extra-file`, lalu
  menghapusnya di blok `finally`.
- Nama database, username, dan host diperiksa dengan pola aman sebelum
  dipakai. Password yang berisi baris baru ditolak.
- File dump disimpan di `storage/app/database-backups/{uuid-server}/` dengan
  mode `0640`, dan file setengah jadi dihapus bila dump gagal.
- `AutomaticDatabaseBackupSettings` menyimpan opsi di tabel settings
  (`backup:database:auto:*`) dan `SettingsServiceProvider` memetakannya ke
  `config('backup.database.auto.*')`.
- `AutomaticDatabaseBackupService` menulis satu dump per database per hari dan
  memutar retensi per database: semua dump dalam jendela hari, dump pertama
  tiap minggu, dan dump pertama tiap bulan. Dump terbaru selalu disimpan.
  Semua penghitung `0` menyimpan semua dump.
- Command `p:dbbackups:auto`, dijadwalkan setiap hari pada jam yang disimpan,
  dan hanya berjalan bila fitur diaktifkan. Didaftarkan di `app/Console/Kernel.php`.
- Halaman admin `/admin/backup` mendapat kotak kedua: status, jam jalan, nama
  (`[DATE]` menjadi tanggal), retensi hari/minggu/bulan, dan daftar database
  host yang dilewati. Disimpan lewat `AutomaticDatabaseBackupController`.
- API client: `GET /api/client/servers/{server}/databases/backups` untuk daftar
  dan `GET .../databases/backups/{backup}/download` untuk unduh. Daftar butuh
  `database.read`; unduh butuh `database.view_password` karena satu dump memuat
  seluruh isi database. Unduhan dicatat di activity log
  (`server:database.backup.download`) dengan label `en`/`id`.
- Halaman Databases di client menampilkan bagian "Cadangan Basis Data
  Otomatis" (komponen `DatabaseBackups`) dengan tombol unduh. Tidak ada tombol
  ubah atau hapus untuk user.
- Config baru di `config/backup.php`: `backup.database.mysqldump` (env
  `ZEROSIX_MYSQLDUMP`, default `mysqldump`) dan `backup.database.timeout`
  (env `ZEROSIX_MYSQLDUMP_TIMEOUT`, default 900 detik).

### Yang tidak termasuk

- Pemulihan otomatis dari dump tidak dibuat. Dump bisa diunduh lalu dipulihkan
  manual (misalnya lewat phpMyAdmin).
- File dump tidak ikut terhapus bila server atau database dihapus langsung di
  database. Barisnya hilang karena cascade, file lama perlu dibersihkan manual
  dari `storage/app/database-backups`.
- Batas ukuran dump tidak ada. Pantau ruang disk panel.

## 2. Pengaturan teks embed Discord

Addon `discord-notifications` mengatur teks embed per route lewat tabel
`discord_embed_lang`. ZeroSix sekarang punya versi yang memakai event activity
log, karena itulah sumber notifikasi Discord di panel ini.

- Tabel baru `discord_embed_messages` (migration
  `2026_12_10_000002_create_discord_embed_messages_table.php`): satu baris per
  event, berisi judul dan deskripsi. Nama event unik.
- `DiscordEmbedText` menyusun judul dan deskripsi. Placeholder yang tersedia:
  `:event`, `:server`, `:actor`, `:description`, dan `:action`. Teks dibatasi
  256 karakter untuk judul dan 4096 untuk deskripsi, dan tag HTML dibuang.
- Template global baru: `webhook.activity_title` (default
  `ZeroSix: :event`) dan `webhook.admin_title` (default
  `ZeroSix admin action: :action`). Baris per event menimpa template untuk event
  itu saja.
- `DiscordWebhookService` memakai `DiscordEmbedText` untuk activity dan aksi
  admin. Filter event sensitif dan validasi URL Discord tidak berubah.
- Halaman baru `Settings -> Discord` (`/admin/settings/discord`, tab di
  navigasi settings) berisi URL webhook, username bot, author, warna, opsi aksi
  admin, dua template di atas, dan tabel teks per event (tambah/hapus baris).
- Kotak "Discord Notifications" di halaman Advanced dipindah ke halaman baru
  ini supaya hanya ada satu tempat pengaturan. Aturan validasinya juga dipindah
  ke `DiscordSettingsFormRequest`; `AdvancedSettingsFormRequest` tidak lagi
  memuat field webhook, jadi halaman Advanced tetap bisa disimpan.
- Saat simpan, baris dengan nama event kosong dilewati, event ganda dihapus, dan
  baris yang tidak ada di form dihapus dari tabel.

## Pemeriksaan

- `php -l` untuk semua file PHP yang berubah: tidak ada error.
- `php artisan view:cache`: sukses.
- `php artisan route:list`: route database backup dan `/admin/settings/discord`
  terdaftar; `php artisan list` memuat `p:dbbackups:auto`.
- `tsc --noEmit`: lulus. `eslint` pada file baru: 0 error (satu impor tak
  terpakai sudah dibuang).
- `yarn build:production`: webpack compiled successfully, 48,3 detik, 0 error.

## Yang belum dicek

- Panel live belum dibuka. Halaman admin baru, bagian database backup di client,
  dan pengiriman embed ke Discord belum dilihat langsung.
- `mysqldump` belum dijalankan sungguhan karena tidak ada database server di
  lingkungan ini. Di server, pastikan program itu ada dan bisa memakai
  kredensial database host.
- Migrasi baru belum dijalankan di panel live.

## Langkah pasang di panel

1. Unggah file baru, atau pasang arsip rilis setelah tag digeser.
2. `php artisan migrate --force`
3. Pastikan `mysqldump` ada (`command -v mysqldump`), atau isi
   `ZEROSIX_MYSQLDUMP` di `.env`.
4. `php artisan optimize:clear`
5. Pastikan cron panel berjalan setiap menit, lalu aktifkan kedua aturan di
   `/admin/backup`.
