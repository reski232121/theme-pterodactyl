# Audit panel live panel.ryucloud.web.id

Tanggal: 2026-12-09
Versi theme: `1.2.1`
Akun uji: `admin` (root admin). Semua halaman dibuka di browser pada lebar 1440 px.

Hasil ini belum diubah menjadi kode. Ini daftar temuan untuk dikerjakan setelah
disetujui.

## 1. Kritis

### 1.1 Bahasa Indonesia di client rusak (raw key)

Saat bahasa akun diganti ke `id`, seluruh sidebar dan judul client menampilkan
`client.nav.console`, `client.nav.files`, `client.nav.startup`, dan seterusnya.

Penyebab: `resources/scripts/i18n.ts` memakai `fallbackLng: 'en'`, jadi
`i18next-multiload-backend-adapter` meminta dua bahasa sekaligus:

```
GET /locales/locale.json?locale=id+en&namespace=strings&hash=…
302 (redirect)
```

`LocaleRequest` hanya menerima `locale` dengan regex `^[a-z]{1,191}$`, sehingga
`id+en` gagal validasi. JSON terjemahan tidak pernah dimuat dan i18next
menampilkan key mentah. Bahasa Inggris lolos karena tidak ada bahasa fallback
tambahan.

Perbaikan yang diusulkan: kirim bahasa satu per satu (matikan `allowMultiLoading`
atau `fallbackLng: false` lalu muat `en` manual), atau longgarkan `LocaleRequest`
agar menerima daftar bahasa. Endpoint sudah mengembalikan bentuk
`{"id":{"strings":{…}}}` dengan 400 key, jadi datanya sendiri lengkap.

### 1.2 Footer login masih Pterodactyl

`resources/scripts/components/auth/LoginFormContainer.tsx` baris 65-73 masih
menulis `&copy; 2015 - <tahun> … Pterodactyl Software` dengan tautan
`https://pterodactyl.io`. Key `strings.php` `copyright` juga masih
`&copy; 2015 - :year Pterodactyl Software`. Halaman login live menampilkan teks
itu.

### 1.3 Kredensial dan konfigurasi default

- Akun `admin` memakai sandi `admin`. Ganti sebelum panel dipakai publik, dan
  aktifkan 2FA.
- Advanced settings masih memakai reCAPTCHA key bawaan panel (panel sendiri
  menampilkan peringatan). Isi key milik sendiri atau matikan captcha.
- `APP_API_CLIENT_RATELIMIT` = 256 per menit. Navigasi cepat antar halaman
  client sempat mendapat `429` karena satu halaman memanggil beberapa endpoint.
  Bukan bug, tetapi naikkan bila user sering kena.

## 2. UI bawaan Pterodactyl yang masih terlihat

1. Halaman kosong client (Backups, Databases, Schedules) hanya teks polos tanpa
   kartu dan tanpa judul halaman.
2. Halaman 404 client memakai ilustrasi bawaan Pterodactyl (daun putih dan
   karakter biru) yang tidak cocok dengan tema gelap.
3. Admin server view: kartu "Server Owner" dan "Server Node" masih kotak abu-abu
   bawaan AdminLTE; avatar default.
4. Admin node view: dua `info-box` hijau pekat (`bg-green`) di bagian
   At-a-Glance, warna bawaan. Ini satu-satunya sisa palet Bootstrap yang
   terdeteksi lewat pemindaian computed style.
5. Admin overview: tombol "Get Help (via Discord)", "Documentation", "GitHub",
   "Support the Project" masih menuju situs Pterodactyl.
6. Halaman egg: input file bawaan browser ("Choose File / No file chosen") dan
   tombol "Update Egg" berwarna merah, padahal aksinya bukan destruktif.
7. Tombol tidak konsisten: "Edit" di Announcements biru, sedangkan "Create
   Announcement", "Export CSV", dan "Create Installation" hijau outline.
   Tombol primary lain memakai cyan.
8. Halaman Automatic phpMyAdmin baru memuat kotak "IMPORTANT! … join our Discord
   / read the documentation" tanpa tautan yang berfungsi.
9. Footer menampilkan tahun dobel: `© 2026 - 2026` di admin, client, dan halaman
   error (`layouts/admin.blade.php` baris 194 dan footer client).
10. `document.documentElement.lang` kosong di client.
11. Grafik Network di console hanya menampilkan dua ikon oranye tanpa label
    In/Out.
12. Tabel admin tanpa baris (phpMyAdmin, Mounts) tidak punya pesan kosong.
13. Node settings: teks bantuan "SFTP Hostname Alias" muncul di antara label dan
    input, sedangkan field lain menaruhnya di bawah input.

## 3. Addon: hasil uji

| Addon | Status | Catatan |
| --- | --- | --- |
| Theme settings | OK | Tersimpan dan tampil |
| Language switcher | Rusak | Lihat 1.1 |
| Announcement dismiss | Belum diuji | Butuh akun user kedua |
| Error 404/500 bertema | Sebagian | Ilustrasi masih bawaan |
| Favicon/theme-color | OK | — |
| Notes & tags server | OK | Ada di tab Details admin |
| Email bertema | Belum diuji | Butuh kirim email |
| Activity log filter + CSV | OK | Export mengembalikan `text/csv` 200 |
| Subdomain manager | OK | Halaman settings tampil |
| Backup scheduler UI | OK | Tab Backup Schedule tampil |
| Discord webhook | Sebagian | Field ada di admin dan client (owner); pengiriman belum diuji |
| Admin role | OK | Dropdown muncul di user view |
| SFTP alias | OK | Field ada; client memakai FQDN karena alias kosong |
| Config editor | OK | Panel muncul di halaman egg |
| Automatic phpMyAdmin | Sebagian | Form tampil; belum ada entri, tombol client belum diuji |
| Auto backup | Sebagian | Halaman settings OK; belum ada backup otomatis yang berjalan |
| IP asli di activity log | OK | Baris baru menampilkan IPv6 asli; baris lama tetap 127.0.0.1 |
| Node maintenance badge | Belum diuji | Node tidak dalam maintenance |

## 4. Catatan lain

- Server `testing` berstatus Offline dan console berhenti di spinner. Cek proses
  Wings di node sebelum menyimpulkan bug tema.
- Subuser tidak melihat webhook belum diuji karena panel hanya punya satu akun.
