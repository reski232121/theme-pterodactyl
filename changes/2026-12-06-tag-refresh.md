# Tag 1.0.0 digeser ke commit palette admin

## Ringkasan

- Tag `1.0.0` dipindah dari `026399c7b` ke `8164e58a5` (lokal dan remote).
  Sekarang tag memuat penggabungan aturan `.content-wrapper`, penghapusan
  selector `html` mentah, dan `tests/Unit/Extensions/Themes/AdminThemeScopeTest.php`.
- `theme.json` tetap `1.0.0` / `pterodactyl` `1.15.3`, jadi workflow Release
  tetap lolos pengecekan versi.
- Arsip rilis (`panel.tar.gz`, `panel.zip`) dibuat ulang dari commit baru lewat
  workflow `Release` (run tag push + satu `workflow_dispatch` dengan input
  `tag=1.0.0`). Keduanya sukses.
- Verifikasi isi `panel.tar.gz` yang diunduh: blok surface memuat
  `body.skin-blue .content-wrapper` dan `.content-wrapper .content` satu kali,
  tidak ada selector `html` mentah, dan `theme.json` di arsip tetap `1.0.0`.

## Catatan

- Tag digeser lewat API ref (`PATCH refs/tags/1.0.0`, `force`), bukan force-push.
- Halaman repo GitHub masih menampilkan `Contributors 118 (118) + 104 contributors`
  walau API `contributors?anon=1`, `graphs/contributors`, dan
  `graphs/contributors-data` (sesi login) hanya berisi `reski232121` dengan 26
  commit. Ini angka cache sisi GitHub; tidak ada cara membersihkannya dari repo.
- Tidak ada perubahan kode pada commit ini; hanya catatan rilis.
