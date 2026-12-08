# Admin panel selalu berbahasa Inggris

## Masalah

Bahasa adalah preferensi akun (`users.language`) dan `LanguageMiddleware`
menerapkannya ke seluruh grup middleware `web`, termasuk `/admin`. Akibatnya
admin yang memilih Bahasa Indonesia mendapat campuran: pesan validasi,
pagination, dan beberapa string panel berbahasa Indonesia, sementara label view
admin (`resources/lang/en/admin/*` tidak punya padanan `id`) serta teks yang
di-hardcode di Blade tetap Inggris. Tampilan jadi tidak konsisten.

## Perubahan

- `app/Http/Middleware/LanguageMiddleware.php`: locale di-resolve lewat
  `resolveLocale()`. Request ke `admin` dan `admin/*` memakai locale default
  aplikasi (`config('app.locale')`, yaitu `en`), sedangkan area client tetap
  memakai `users.language`. Preferensi akun tidak diubah, jadi language
  switcher tetap berfungsi untuk panel client.
- `tests/Unit/Http/Middleware/LanguageMiddlewareTest.php`: menambahkan dua kasus
  admin (user dengan `language = id` dan guest) yang memastikan locale `en`, dan
  menyesuaikan dua tes lama dengan stub `Request::is()`.
- `README.md`: bagian Language menjelaskan bahwa panel admin selalu Inggris.

## Verifikasi

- `php -l app/Http/Middleware/LanguageMiddleware.php`
- `phpunit tests/Unit` (seluruh suite unit)

Tidak ada perubahan route, migration, aset frontend, atau versi tema; versi
tetap `1.2.1`.
