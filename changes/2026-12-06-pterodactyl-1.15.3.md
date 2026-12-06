# Pembaruan versi Pterodactyl dan README

Tanggal: 2026-12-06

## Perubahan

- `config/app.php`: versi panel Pterodactyl dari `1.15.2` menjadi `1.15.3`.
- `README.md`: seluruh langkah instalasi diganti dari alur Nookure/NookTheme ke alur
  ZeroSix, memakai `panel.tar.gz` dan `panel.zip` dari tag theme `1.0.0`; ditambah
  jalur from-source dan cara rebranding lewat `theme.json`.
- Kompatibilitas release 1.0.0 diperbarui ke Pterodactyl Panel `1.15.3`.
- Basis kode disamakan dengan upstream `release/v1.15.3`: `DatabaseRepository` memakai
  identifier yang di-quote, `DROP DATABASE IF EXISTS` lewat schema builder, dan penanganan
  wildcard pada `GRANT`; test integrasi `tests/Integration/Repositories/DatabaseRepositoryTest.php`
  ditambahkan dari upstream. Lapisan theme ZeroSix tidak diubah.
- `README.md`: link dokumentasi panel dan Wings diganti ke alamat `docs.pterodactyl.io` yang baru.
- `config/app.php`: sisa `fork-version` NookTheme (`1.4.0`) dan blok komentarnya dihapus;
  identitas theme sekarang hanya di `theme.json`.
- `resources/views/admin/index.blade.php`: banner versi memakai `config('theme.version')`,
  dan link instruksi update tidak lagi menunjuk repo NookTheme.
- Riwayat upstream `pterodactyl/panel` di-fetch penuh dan digabung dengan merge
  `-s ours` (`--allow-unrelated-histories`), supaya sinkronisasi versi berikutnya
  cukup `git merge pterodactyl/release/...` tanpa menyentuh isi panel.

## Catatan

Tag dan release tetap memakai versi theme (`1.0.0`), bukan versi Pterodactyl.
