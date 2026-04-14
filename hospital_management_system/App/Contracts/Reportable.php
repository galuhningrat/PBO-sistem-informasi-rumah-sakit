<?php

namespace App\Contracts;

/**
 * Interface Reportable
 *
 * Kontrak fungsional yang WAJIB diimplementasikan oleh setiap
 * entitas yang dapat menghasilkan informasi & laporan formal.
 *
 * Konsep: Interface mendefinisikan "kemampuan", bukan "identitas".
 * Artinya, class apa saja (bukan hanya Person) bisa di-implement interface ini.
 *
 * @package App\Contracts
 */
interface Reportable
{
    /**
     * Mengembalikan ringkasan informasi singkat suatu entitas.
     * Wajib bersifat public sesuai aturan Interface.
     */
    public function getInfo(): string;

    /**
     * Menghasilkan teks laporan formal yang terformat.
     */
    public function generateReport(): string;
}
