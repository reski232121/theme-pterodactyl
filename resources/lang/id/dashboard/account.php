<?php

return [
    'email' => [
        'title' => 'Perbarui email Anda',
        'updated' => 'Alamat email Anda telah diperbarui.',
    ],
    'password' => [
        'title' => 'Ubah kata sandi Anda',
        'requirements' => 'Kata sandi baru minimal 8 karakter.',
        'updated' => 'Kata sandi Anda telah diperbarui.',
    ],
    'two_factor' => [
        'button' => 'Atur Autentikasi Dua Faktor',
        'disabled' => 'Autentikasi dua faktor dinonaktifkan pada akun Anda. Anda tidak akan diminta token saat masuk.',
        'enabled' => 'Autentikasi dua faktor aktif pada akun Anda! Mulai sekarang Anda perlu memasukkan kode dari perangkat saat masuk.',
        'invalid' => 'Token yang diberikan tidak valid.',
        'setup' => [
            'title' => 'Siapkan autentikasi dua faktor',
            'help' => 'Tidak bisa memindai kode? Masukkan kode berikut ke aplikasi Anda:',
            'field' => 'Masukkan token',
        ],
        'disable' => [
            'title' => 'Nonaktifkan autentikasi dua faktor',
            'field' => 'Masukkan token',
        ],
    ],
];
