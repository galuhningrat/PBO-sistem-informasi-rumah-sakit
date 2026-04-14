<?php

namespace App\Models;

/**
 * Class Pasien
 *
 * Child class dari Person (Inheritance ke-2).
 * Mewarisi semua atribut dan method dari Person,
 * lalu memperluas dengan data spesifik pasien.
 *
 * Konsep yang diterapkan:
 * - [INHERITANCE]        : extends Person
 * - [PARENT KEYWORD]     : parent::__construct() di constructor
 * - [METHOD OVERRIDING]  : getInfo() dan generateReport() di-override
 * - [ENCAPSULATION]      : $keluhan dan $tanggalMasuk bersifat private
 * - [NAMESPACE]          : App\Models
 *
 * @package App\Models
 */
class Pasien extends Person
{
    // ENCAPSULATION: private
    private string $keluhan;
    private string $tanggalMasuk;

    /**
     * Constructor Pasien.
     * PARENT KEYWORD: Memanggil constructor Person untuk $nama & $id.
     */
    public function __construct(
        string $nama,
        string $id,
        string $keluhan,
        string $tanggalMasuk = ''
    ) {
        // PARENT KEYWORD
        parent::__construct($nama, $id);

        $this->keluhan      = $keluhan;
        $this->tanggalMasuk = $tanggalMasuk ?: date('d-m-Y');
    }

    public function getKeluhan(): string
    {
        return $this->keluhan;
    }

    public function getTanggalMasuk(): string
    {
        return $this->tanggalMasuk;
    }

    /**
     * METHOD OVERRIDING — menimpa getInfo() dari abstract Person.
     */
    public function getInfo(): string
    {
        return "[Pasien]  " . $this->getBaseInfo() . " | Keluhan: {$this->keluhan}";
    }

    /**
     * METHOD OVERRIDING — implementasi generateReport() dari Interface Reportable.
     */
    public function generateReport(): string
    {
        $line = str_repeat('─', 40);
        return implode("\n", [
            "╔ LAPORAN DATA PASIEN",
            "│ ID           : {$this->getId()}",
            "│ Nama         : {$this->nama}",
            "│ Keluhan      : {$this->keluhan}",
            "│ Tgl. Masuk   : {$this->tanggalMasuk}",
            "╚{$line}",
        ]);
    }
}
