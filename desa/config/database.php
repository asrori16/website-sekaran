<?php
// -------------------------------------------------------------------------
//
// Letakkan username, password dan database sebetulnya di file ini.
// File ini JANGAN di-commit ke GIT. TAMBAHKAN di .gitignore
// -------------------------------------------------------------------------

// Data Konfigurasi MySQL yang disesuaikan

$db['default']['hostname'] = 'localhost';
$db['default']['username'] = 'root';
$db['default']['password'] = 'eyJpdiI6ImphME4rMFNhaWlUTjc3d3RGOFdnTFE9PSIsInZhbHVlIjoianlSRjlESHhobXk2S2Nua2l6ZURUdz09IiwibWFjIjoiZTkwOWE0ZWUyNTRjM2VmYmI4MzhmOTQ5M2FjZWJmZTJhODYwOTFhZWYwZDA2YzUyZjYzMmQxMWFkZTM3Nzc2OCIsInRhZyI6IiJ9';
$db['default']['port']     = 3306;
$db['default']['database'] = 'db_sekaran1';
$db['default']['dbcollat'] = 'utf8mb4_general_ci';

/*
| Untuk setting koneksi database 'Strict Mode'
| Sesuaikan dengan ketentuan hosting
*/
$db['default']['stricton'] = true;

/*
| Konfigurasi options digunakan untuk menyisipkan opsi tambahan
| saat mengatur koneksi ke database.
*/
$db['default']['options'] = [
    // PDO::ATTR_EMULATE_PREPARES => true,
];