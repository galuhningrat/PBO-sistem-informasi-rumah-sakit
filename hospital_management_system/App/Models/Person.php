<?php

namespace App\Models;

use App\Contracts\Reportable;

/**
 * Abstract Class Person
 *
 * Merupakan BLUEPRINT / TEMPLATE dasar untuk semua entitas yang
 * merepresentasikan manusia (Dokter, Pasien, dll).
 *
 * Mengapa Abstract?
 * - "Person" terlalu generik untuk di-instantiasi langsung.
 *   Di rumah sakit, tidak ada entitas yang disebut "Person" saja;
 *   seseorang pasti adalah Dokter ATAU Pasien.
 * - Memaksa setiap child class untuk mendefinisikan getInfo()
 *   dan generateReport() sesuai konteks masing-masing.
 *
 * Konsep yang diterapkan:
 * - [ABSTRACT CLASS]  : Kelas ini tidak bisa di-instantiasi langsung.
 * - [INTERFACE]       : Mengimplementasikan kontrak Reportable.
 * - [ENCAPSULATION]   : $nama (protected), $id (private).
 * - [NAMESPACE]       : App\Models
 *
 * @package App\Models
 */
abstract class Person implements Reportable
{
    // ENCAPSULATION: protected - bisa diakses child class, tidak bisa dari luar
    protected string $nama;

    // ENCAPSULATION: private - hanya bisa diakses via getter
    private string $id;

    /**
     * Constructor Person.
     * Bisa dimiliki abstract class, namun hanya bisa dipanggil via parent::
     */
    public function __construct(string $nama, string $id)
    {
        $this->nama = $nama;
        $this->id   = $id;
    }

    /**
     * Getter untuk $id yang bersifat private.
     * Ini adalah implementasi Encapsulation.
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * Getter untuk $nama.
     */
    public function getNama(): string
    {
        return $this->nama;
    }

    /**
     * Concrete method: tersedia untuk semua child class.
     * Child boleh pakai ini apa adanya atau men-override-nya.
     */
    public function getBaseInfo(): string
    {
        return "ID: {$this->id} | Nama: {$this->nama}";
    }

    // =========================================================
    // ABSTRACT METHODS — wajib diimplementasikan oleh child class
    // =========================================================

    /**
     * Dari Interface Reportable.
     * Setiap child WAJIB mendefinisikan cara menampilkan info-nya sendiri.
     * Inilah yang memungkinkan Method Overriding secara terstruktur.
     */
    abstract public function getInfo(): string;

    /**
     * Dari Interface Reportable.
     * Setiap child WAJIB mendefinisikan format laporan formalnya.
     */
    abstract public function generateReport(): string;
}
