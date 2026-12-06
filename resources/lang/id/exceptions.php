<?php

return [
    'daemon_connection_failed' => 'Terjadi kesalahan saat berkomunikasi dengan daemon sehingga menghasilkan kode respons HTTP/:code. Kesalahan ini telah dicatat.',
    'node' => [
        'servers_attached' => 'Node harus tidak memiliki server terhubung agar dapat dihapus.',
        'daemon_off_config_updated' => 'Konfigurasi daemon telah diperbarui, tetapi terjadi kesalahan saat memperbarui file konfigurasi di Daemon secara otomatis. Perbarui file konfigurasi (config.yml) secara manual agar perubahan berlaku.',
    ],
    'allocations' => [
        'server_using' => 'Saat ini ada server yang memakai alokasi ini. Alokasi hanya dapat dihapus jika tidak ada server yang memakainya.',
        'too_many_ports' => 'Menambahkan lebih dari 1000 port dalam satu rentang sekaligus tidak didukung.',
        'invalid_mapping' => 'Pemetaan untuk :port tidak valid dan tidak dapat diproses.',
        'cidr_out_of_range' => 'Notasi CIDR hanya mengizinkan mask antara /25 dan /32.',
        'port_out_of_range' => 'Port dalam alokasi harus lebih besar dari 1024 dan kurang dari atau sama dengan 65535.',
    ],
    'nest' => [
        'delete_has_servers' => 'Nest yang masih memiliki server aktif tidak dapat dihapus dari panel.',
        'egg' => [
            'delete_has_servers' => 'Egg yang masih memiliki server aktif tidak dapat dihapus dari panel.',
            'invalid_copy_id' => 'Egg yang dipilih untuk menyalin skrip tidak ada, atau sedang menyalin skripnya sendiri.',
            'must_be_child' => 'Direktif "Salin Pengaturan Dari" untuk Egg ini harus berupa opsi anak dari Nest yang dipilih.',
            'has_children' => 'Egg ini adalah induk dari satu atau lebih Egg lain. Hapus Egg tersebut sebelum menghapus Egg ini.',
        ],
        'variables' => [
            'env_not_unique' => 'Variabel lingkungan :name harus unik untuk Egg ini.',
            'reserved_name' => 'Variabel lingkungan :name dilindungi dan tidak dapat dipakai.',
            'bad_validation_rule' => 'Aturan validasi ":rule" bukan aturan yang valid untuk aplikasi ini.',
        ],
        'importer' => [
            'json_error' => 'Terjadi kesalahan saat membaca file JSON: :error.',
            'file_error' => 'File JSON yang diberikan tidak valid.',
            'invalid_json_provided' => 'File JSON yang diberikan tidak dikenali formatnya.',
        ],
    ],
    'subusers' => [
        'editing_self' => 'Mengubah akun subpengguna Anda sendiri tidak diizinkan.',
        'user_is_owner' => 'Anda tidak dapat menambahkan pemilik server sebagai subpengguna server ini.',
        'subuser_exists' => 'Pengguna dengan alamat email tersebut sudah terdaftar sebagai subpengguna server ini.',
    ],
    'databases' => [
        'delete_has_databases' => 'Tidak dapat menghapus host basis data yang masih memiliki basis data aktif.',
    ],
    'tasks' => [
        'chain_interval_too_long' => 'Interval maksimum untuk tugas berantai adalah 15 menit.',
    ],
    'locations' => [
        'has_nodes' => 'Tidak dapat menghapus lokasi yang masih memiliki node aktif.',
    ],
    'users' => [
        'node_revocation_failed' => 'Gagal mencabut kunci pada <a href=":link">Node #:node</a>. :error',
    ],
    'deployment' => [
        'no_viable_nodes' => 'Tidak ada node yang memenuhi syarat untuk penerapan otomatis.',
        'no_viable_allocations' => 'Tidak ada alokasi yang memenuhi syarat untuk penerapan otomatis.',
    ],
    'api' => [
        'resource_not_found' => 'Sumber daya yang diminta tidak ada di server ini.',
    ],
];
