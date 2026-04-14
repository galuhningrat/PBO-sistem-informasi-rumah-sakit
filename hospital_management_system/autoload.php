<?php

/**
 * autoload.php — PSR-4 Autoloader
 *
 * Mekanisme yang secara OTOMATIS memuat file PHP yang berisi definisi class
 * saat class tersebut pertama kali digunakan, tanpa perlu menulis
 * require_once secara manual untuk setiap file.
 *
 * Cara kerja:
 * 1. PHP mendeteksi bahwa sebuah class belum dimuat.
 * 2. PHP memanggil fungsi yang didaftarkan di spl_autoload_register().
 * 3. Fungsi ini menerjemahkan nama class (dengan namespace) menjadi path file.
 * 4. File tersebut di-require secara otomatis.
 *
 * Contoh terjemahan (PSR-4):
 *   Class name   : App\Models\Dokter
 *   Prefix       : App\
 *   Base dir     : /path/to/project/App/
 *   Relative     : Models\Dokter
 *   File path    : /path/to/project/App/Models/Dokter.php  ✅
 */

spl_autoload_register(function (string $className): void {

    // Prefix namespace yang kita tanggung jawabi
    $prefix   = 'App\\';

    // Direktori root untuk prefix tersebut
    $base_dir = __DIR__ . '/App/';

    // Jika class tidak berasal dari namespace 'App\', lewati
    if (strncmp($prefix, $className, strlen($prefix)) !== 0) {
        return;
    }

    // Ambil bagian nama class setelah prefix "App\"
    // Contoh: "App\Models\Dokter" → "Models\Dokter"
    $relativeClass = substr($className, strlen($prefix));

    // Terjemahkan backslash (\) ke slash (/) dan tambahkan ekstensi .php
    // Contoh: "Models\Dokter" → "/path/to/App/Models/Dokter.php"
    $file = $base_dir . str_replace('\\', '/', $relativeClass) . '.php';

    // Muat file jika ada
    if (file_exists($file)) {
        require $file;
    }
});
