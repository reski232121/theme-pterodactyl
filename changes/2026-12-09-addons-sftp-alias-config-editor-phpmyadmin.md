# Addon pihak ketiga: SFTP Alias, Config Editor, Automatic phpMyAdmin

Tanggal: 2026-12-09
Versi theme: `1.2.1` (tidak naik)

## Sumber

Repo `reski232121/addon` berisi enam zip addon. Tiga yang belum ada di ZeroSix
digabung apa adanya, tiga lainnya dilewati karena sudah ada padanannya:

| Addon | Keputusan |
| --- | --- |
| SFTP-Alias | Digabung |
| Config Editor | Digabung |
| Automatic phpMyAdmin | Digabung |
| Node Maintenance v1.4.1 | Dilewati: ZeroSix sudah punya `is_node_under_maintenance` |
| Automatic Backup | Dilewati: ZeroSix sudah punya backup scheduler sendiri |
| Discord Notifications v2.0.7 | Dilewati: ZeroSix sudah punya `DiscordWebhookListener` |

## 1. SFTP Alias

Kolom baru `nodes.sftp_alias` (nullable, setelah `fqdn`).

- Migration: `database/migrations/2026_12_09_000001_add_sftp_alias_to_nodes_table.php`.
- Admin: field "SFTP Hostname Alias" di `admin/nodes/view/settings.blade.php`.
- CLI: opsi `--sftpAlias` di `node:make`.
- Model, repository, form request admin/API, factory, dan
  `NodeUpdateService` ikut menyimpan kolom ini.
- `ServerTransformer` memakai `sftp_alias ?? fqdn` untuk `sftp_details.ip`,
  jadi panel client menampilkan host alias tanpa mengubah FQDN node.

## 2. Config Editor

Tabel baru `config_files` (`egg_id`, `path`, `type`), satu baris per file.

- Migration: `database/migrations/2026_12_09_000002_create_config_files_table.php`
  (unique `egg_id` + `path`, foreign key cascade ke `eggs`).
- Model `ConfigFile`, relasi `Egg::configs()`, transformer client.
- Admin: panel "Config Editor Files" di halaman view egg. Simpan lewat
  `EggController::store/update`, yang memisahkan `config`/`config_type`
  dari data egg lalu mengganti baris lama.
- Client: route `/server/:id/files/configs` dan `/files/configs/edit`, tombol
  "Config Files" di file manager, serta editor untuk `properties`, `ini`,
  `env`, `json`, `cfg`, dan `yml`.
- `EggDeletionService` menghapus baris config saat egg dihapus.
- `MessageBox` sekarang menerima `React.ReactNode`, bukan hanya `string`.

### Perbaikan keamanan

Addon asli menerima path apa saja dari admin. ZeroSix menambahkan
`ConfigFile::isAllowedPath()`: path absolut, `~`, `..`, backslash, dan null byte
ditolak. Tipe file dibatasi ke `ConfigFile::ALLOWED_TYPES`, dan baris yang tidak
valid dilewati, bukan disimpan. Ada tes unit di
`tests/Unit/Models/ConfigFileTest.php`.

## 3. Automatic phpMyAdmin

- Tabel `automatic_phpmyadmin` (migration
  `2026_12_09_000003_create_automatic_phpmyadmin_table.php`). Tiga migration asli
  digabung menjadi satu yang bersih, dengan foreign key ke `database_hosts`.
- Halaman admin `/admin/automatic-phpmyadmin` (index, new, view) dan menu sidebar.
- Permission baru `database.view_on_phpmyadmin`; deskripsinya muncul di editor
  subuser.
- Endpoint client `POST /api/client/servers/{server}/databases/{database}/get-token`
  mengembalikan token terenkripsi. Endpoint juga menuntut
  `database.view_password` supaya token tidak bisa dipakai tanpa izin lihat sandi.
- Tombol phpMyAdmin di baris database client membuka `{url}/token.php` setelah
  menulis cookie token.
- Sisi phpMyAdmin tetap perlu disiapkan manual: unggah `token.php` dan
  `token-logout.php` ke folder phpMyAdmin, lalu samakan `encryption_key`,
  `encryption_iv`, `cookie_name`, dan `cookie_domain` dengan data di panel.

## Catatan lisensi

Config Editor dan Node Maintenance adalah addon berbayar. Kode Config Editor
masuk ke repo ini atas permintaan pemilik repo. Kalau repo ini dibagikan publik,
cek ulang izin penjualnya.

## Pemeriksaan

- `php -l` semua file PHP yang berubah: tidak ada error.
- `phpstan`: tidak ada error baru; sisa temuan adalah baseline lama
  (`ActivityLogController`, `HasRealtimeIdentifier`, dan pola ignore yang tidak
  cocok) yang tidak tersentuh perubahan ini.
- `php-cs-fixer`: file baru dan file yang diubah sudah diformat.
- `yarn tsc --noEmit`: lulus.
- `eslint`: lulus untuk semua file TS/TSX yang berubah.
- Uji visual di panel belum dilakukan.

## Tambahan 2026-12-09

### Audit log pada endpoint get-token

`POST /api/client/servers/{server}/databases/{database}/get-token` sekarang:

- Menolak request kalau user tidak punya `database.read` **atau** `database.update`.
- Tetap menolak kalau tidak punya `database.view_password`.
- Mencatat event `server:database.view-on-phpmyadmin` ke activity log dengan
  subject database dan properti `name`.
- Label log ditambahkan di `resources/lang/en/activity.php` dan
  `resources/lang/id/activity.php`.

### Panel Config Editor di halaman egg baru

`resources/views/admin/eggs/new.blade.php` sekarang punya panel
"Config Editor Files" yang sama dengan halaman view egg: baris path + tipe,
tombol Add File dan hapus baris. Data dari form ini diproses oleh
`EggController::store` yang sudah ada, jadi tidak ada perubahan backend.

Pemeriksaan: `php -l` bersih, `php artisan view:cache` sukses, tes
`ConfigFileTest` lulus, `php-cs-fixer` bersih, `phpstan` tanpa error baru.
Tampilan panel baru belum dilihat langsung di browser.

## Pengerasan endpoint get-token

Endpoint ini mengembalikan sandi database dalam bentuk terenkripsi, jadi
sekarang ada dua lapis pemeriksaan.

### Saat menyimpan entri phpMyAdmin

- `url` wajib URL valid dan wajib `https://`.
- `cookie_name` maksimal 10 karakter, hanya huruf, angka, `_`, dan `-`.
- `cookie_domain` harus domain valid (boleh diawali titik).
- `encryption_key` dan `encryption_iv` wajib tepat 16 karakter, memakai minimal
  tiga dari empat jenis karakter (huruf kecil, huruf besar, angka, simbol), dan
  bukan nilai contoh seperti `supersecretencryptionkey`.
- Aturan ini ada di model, request store, dan request update lewat
  `AutomaticPhpMyAdminFormRequest`.

### Saat token dibuat

- Entri harus lengkap: `url`, `cookie_name`, `cookie_domain`, key, dan IV tidak
  boleh kosong.
- `AutomaticPhpMyAdmin::isReadyForToken()` menolak URL non-HTTPS dan key/IV
  lemah.
- Kalau tidak siap, endpoint mengembalikan pesan agar admin memperbaiki entri.
- Halaman admin menampilkan aturan key/IV dan pengingat agar nilainya sama
  dengan `token.php`.

Catatan: `token.php` bawaan addon memakai contoh key 23 karakter. Ganti dengan
key/IV 16 karakter yang sama dengan yang diisi di panel.

Pemeriksaan: `php -l` bersih, 5 tes unit model lulus (24 assertion),
`php-cs-fixer` bersih, `phpstan` tanpa error baru, `php artisan view:cache`
sukses.
