<?php

namespace App\Models;

/**
 * Class Kamar
 *
 * Class mandiri (tidak mewarisi Person) untuk mengelola
 * data fasilitas kamar rawat inap.
 *
 * Konsep yang diterapkan:
 * - [ENCAPSULATION] : Semua atribut private, diakses via getter/setter
 * - [NAMESPACE]     : App\Models
 *
 * @package App\Models
 */
class Kamar
{
    // ENCAPSULATION: semua atribut private
    private string $nomorKamar;
    private string $tipe;
    private bool   $isTersedia  = true;
    private int    $hargaPerMalam;

    // Tarif standar per tipe kamar (bisa dikembangkan ke DB)
    private const TARIF_DEFAULT = [
        'VIP'       => 1_500_000,
        'Kelas 1'   => 750_000,
        'Kelas 2'   => 400_000,
        'Kelas 3'   => 150_000,
    ];

    public function __construct(string $nomor, string $tipe, int $hargaPerMalam = 0)
    {
        $this->nomorKamar   = $nomor;
        $this->tipe         = $tipe;
        // Gunakan tarif dari tabel jika harga tidak diberikan
        $this->hargaPerMalam = $hargaPerMalam > 0
            ? $hargaPerMalam
            : (self::TARIF_DEFAULT[$tipe] ?? 300_000);
    }

    /**
     * Mengubah status kamar menjadi "Terisi".
     * Setter yang mengontrol perubahan state secara aman.
     */
    public function bookingKamar(): void
    {
        $this->isTersedia = false;
    }

    public function isTersedia(): bool
    {
        return $this->isTersedia;
    }

    public function getStatus(): string
    {
        return $this->isTersedia ? '✅ Tersedia' : '❌ Terisi';
    }

    public function getNomor(): string
    {
        return $this->nomorKamar;
    }

    public function getTipe(): string
    {
        return $this->tipe;
    }

    public function getHargaPerMalam(): int
    {
        return $this->hargaPerMalam;
    }

    public function getHargaFormatted(): string
    {
        return 'Rp ' . number_format($this->hargaPerMalam, 0, ',', '.');
    }

    public function getDetailKamar(): string
    {
        return "Kamar {$this->nomorKamar} ({$this->tipe}) — {$this->getStatus()} — {$this->getHargaFormatted()}/malam";
    }
}
