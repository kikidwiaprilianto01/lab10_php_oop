<?php
// Konfigurasi koneksi database (lihat Modul bagian 5.1).
// Sesuaikan dengan database lokal. Jangan unggah kredensial produksi ke repository publik.
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop",

    // Path folder project di web server. Harus sama dengan RewriteBase di .htaccess.
    // Jika project berada di root domain/virtual host, isi dengan "" (kosong).
    "base_url" => "/lab10_php_oop",
];
?>
