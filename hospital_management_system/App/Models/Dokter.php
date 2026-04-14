<?php

namespace App\Models;

/**
 * Class Dokter
 *
 * Child class dari Person (Inheritance ke-1).
 * Mewarisi semua atribut dan method dari Person,
 * lalu memperluas dengan data spesifik dokter.
 *
 * Konsep yang diterapkan:
 * - [INHERITANCE]        : extends Person
 * - [PARENT KEYWORD]     : parent::__construct() di constructor
 * - [METHOD OVERRIDING]  : getInfo() dan generateReport() di-override
 * - [ENCAPSULATION]      : $spesialis dan $jadwal bersifat private
 * - [NAMESPACE]          : App\Models
 *
 * @package App\Models
 */
class Dokter extends Person
{
    // ENCAPSULATION: private, hanya bisa diakses dalam class ini
    private string $spesialis;
    private string $jadwal;

    /**
     * Constructor Dokter.
     * PARENT KEYWORD: Memanggil constructor Person untuk inisialisasi $nama & $id.
     */
    public function __construct(
        string $nama,
        string $id,
        string $spesialis,
        string $jadwal = 'Senin - Jumat'
    ) {
        // PARENT KEYWORD — meneruskan inisialisasi ke constructor induk
        parent::__construct($nama, $id);

        $this->spesialis = $spesialis;
        $this->jadwal    = $jadwal;
    }

    public function getSpesialis(): string
    {
        return $this->spesialis;
    }

    public function getJadwal(): string
    {
        return $this->jadwal;
    }

    /**
     * METHOD OVERRIDING — menimpa getInfo() dari abstract Person.
     * Menggunakan parent::getBaseInfo() untuk mengambil data dasar,
     * lalu menambahkan informasi spesifik Dokter.
     */
    public function getInfo(): string
    {
        // Memanfaatkan concrete method milik parent
        return "[Dokter] " . $this->getBaseInfo() . " | Spesialis: {$this->spesialis}";
    }

    /**
     * METHOD OVERRIDING — implementasi generateReport() dari Interface Reportable
     * yang dideklarasikan abstract di Person.
     */
    public function generateReport(): string
    {
        $line = str_repeat('─', 40);
        return implode("\n", [
            "╔ LAPORAN DATA DOKTER",
            "│ ID         : {$this->getId()}",
            "│ Nama       : {$this->nama}",
            "│ Spesialis  : {$this->spesialis}",
            "│ Jadwal     : {$this->jadwal}",
            "╚{$line}",
        ]);
    }
}
