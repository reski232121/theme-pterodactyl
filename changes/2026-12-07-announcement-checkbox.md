# Checkbox “Show this announcement” tidak menampilkan centang

## Ringkasan

- Gejala: di halaman admin Announcements, checkbox “Show this announcement”
  tidak menampilkan centang meskipun nilai `is_active` aktif.
- Penyebab: markup memakai struktur `<div class="checkbox"><label><input …></label></div>`,
  sedangkan CSS checkbox kustom (`public/themes/pterodactyl/css/checkbox.css`)
  menyembunyikan input asli (`opacity: 0`) dan menampilkan centang lewat
  `input[type="checkbox"]:checked + label::after`. Selector tersebut hanya
  bekerja jika input dan label adalah elemen saudara (input sebelum label),
  bukan input di dalam label. Struktur yang dipakai halaman lain
  (`checkbox checkbox-primary` dengan input lalu label) sudah benar.
- Perbaikan:
  - `resources/views/admin/announcements/index.blade.php` (form New Announcement):
    ubah ke `<div class="checkbox checkbox-primary">` dengan
    `<input … id="new_is_active">` lalu `<label for="new_is_active">`.
  - `resources/views/admin/announcements/view.blade.php` (form Edit):
    ubah ke `<div class="checkbox checkbox-primary">` dengan
    `<input … id="edit_is_active">` lalu `<label for="edit_is_active">`.
- Versi tetap `1.2.1`; tidak ada perubahan struktur/back-end.

## Verifikasi

- Inspeksi markup/CSS: selector `input:checked + label::after` kini cocok.
- (Tidak dijalankan browser test; perubahan hanya blade.)
