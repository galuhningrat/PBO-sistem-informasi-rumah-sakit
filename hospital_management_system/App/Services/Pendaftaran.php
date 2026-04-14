<?php

namespace App\Services;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Kamar;
use App\Contracts\Reportable;

/**
 * Class Pendaftaran
 *
 * Service class yang bertanggung jawab mengelola proses
 * pendaftaran pasien dan relasi antar objek di sistem RS.
 *
 * Konsep yang diterapkan:
 * - [NAMESPACE]      : App\Services (pemisahan layer logika dari model)
 * - [POLIMORFISME]   : Method cetakLaporan() menerima type Reportable,
 *                      sehingga bisa memproses Dokter maupun Pasien
 *                      dengan cara yang seragam.
 * - [USE STATEMENT]  : Mengimpor class dari namespace lain
 *
 * @package App\Services
 */
class Pendaftaran
{
    // Riwayat semua pendaftaran yang telah dibuat
    private array $riwayat = [];

    /**
     * Membuat janji temu / pendaftaran rawat inap.
     * Menghubungkan tiga objek berbeda: Dokter, Pasien, dan Kamar.
     *
     * @return array Record pendaftaran yang baru dibuat
     */
    public function buatJanji(Dokter $dokter, Pasien $pasien, Kamar $kamar): array
    {
        if (!$kamar->isTersedia()) {
            throw new \RuntimeException(
                "Kamar {$kamar->getNomor()} sudah terisi. Pilih kamar lain."
            );
        }

        // Ubah status kamar menjadi terisi
        $kamar->bookingKamar();

        $record = [
            'id_pendaftaran' => 'REG-' . strtoupper(uniqid()),
            'waktu'          => date('d-m-Y H:i:s'),
            'pasien'         => $pasien,
            'dokter'         => $dokter,
            'kamar'          => $kamar,
        ];

        $this->riwayat[] = $record;
        return $record;
    }

    /**
     * Mengambil semua riwayat pendaftaran.
     */
    public function getRiwayat(): array
    {
        return $this->riwayat;
    }

    /**
     * POLIMORFISME via Interface Reportable.
     *
     * Method ini tidak peduli apakah yang dioper adalah Dokter atau Pasien —
     * selama mereka mengimplementasikan Reportable, method ini bisa memproses.
     * Inilah kekuatan interface: mendefinisikan kontrak, bukan implementasi.
     */
    public function cetakLaporan(Reportable $entity): string
    {
        return $entity->generateReport();
    }

    /**
     * Menghasilkan struk pendaftaran yang terformat.
     */
    public function cetakStruk(array $record): string
    {
        /** @var Pasien $pasien */
        $pasien = $record['pasien'];
        /** @var Dokter $dokter */
        $dokter = $record['dokter'];
        /** @var Kamar $kamar */
        $kamar  = $record['kamar'];

        $border = str_repeat('═', 48);
        return implode("\n", [
            "╔{$border}╗",
            "║         STRUK PENDAFTARAN RUMAH SAKIT         ║",
            "╠{$border}╣",
            "║  No. Reg  : {$record['id_pendaftaran']}",
            "║  Waktu    : {$record['waktu']}",
            "╠{$border}╣",
            "║  {$pasien->getInfo()}",
            "║  {$dokter->getInfo()}",
            "╠{$border}╣",
            "║  Lokasi   : {$kamar->getDetailKamar()}",
            "╚{$border}╝",
        ]);
    }
}
