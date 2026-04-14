<?php

/**
 * index.php — Entry Point
 *
 * File utama yang menjalankan sistem.
 * Hanya perlu satu baris require untuk autoloader,
 * semudah itu — tidak ada require_once berantai.
 */

require_once __DIR__ . '/autoload.php';

// ── USE STATEMENTS ──────────────────────────────────────────
// Mengimpor class dari namespace masing-masing.
// Tanpa ini, kita harus menulis \App\Models\Dokter setiap saat.
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Kamar;
use App\Services\Pendaftaran;

// ── INISIALISASI OBJEK ───────────────────────────────────────
// Membuat data sample untuk demo sistem

$dokter1 = new Dokter('Dr. Andi Wijaya, Sp.JP', 'D-001', 'Jantung & Pembuluh Darah');
$dokter2 = new Dokter('Dr. Sari Lestari, Sp.A',  'D-002', 'Anak (Pediatri)', 'Selasa & Kamis');

$pasien1 = new Pasien('Budi Santoso',    'P-005', 'Nyeri Dada & Sesak Napas', '08-04-2026');
$pasien2 = new Pasien('Citra Dewi',      'P-006', 'Demam & Batuk Pilek Anak', '09-04-2026');

$kamar1  = new Kamar('VIP-01', 'VIP');
$kamar2  = new Kamar('K1-07',  'Kelas 1');
$kamar3  = new Kamar('K2-12',  'Kelas 2');  // tidak dipakai, tetap "Tersedia"

// ── PROSES PENDAFTARAN ────────────────────────────────────────
$sistem = new Pendaftaran();

$reg1 = $sistem->buatJanji($dokter1, $pasien1, $kamar1);
$reg2 = $sistem->buatJanji($dokter2, $pasien2, $kamar2);

// ── GENERATE OUTPUT DATA ──────────────────────────────────────
// Polimorfisme: cetakLaporan() menerima Reportable — bisa Dokter atau Pasien
$laporanDokter1 = $sistem->cetakLaporan($dokter1);
$laporanPasien1 = $sistem->cetakLaporan($pasien1);
$laporanDokter2 = $sistem->cetakLaporan($dokter2);
$laporanPasien2 = $sistem->cetakLaporan($pasien2);

$struk1 = $sistem->cetakStruk($reg1);
$struk2 = $sistem->cetakStruk($reg2);

$riwayat = $sistem->getRiwayat();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Rumah Sakit — Mini Projek PBO</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,700;1,9..144,300&display=swap" rel="stylesheet">
    <style>
        /* ── DESIGN SYSTEM ───────────────────────────────────── */
        :root {
            --bg:         #0d1117;
            --surface:    #161b22;
            --surface-2:  #21262d;
            --border:     #30363d;
            --accent:      #3fb950;
            --accent-dim: #1a3d24;
            --blue:        #58a6ff;
            --blue-dim:    #1a2d4a;
            --amber:       #e3b341;
            --amber-dim:   #3d2d0a;
            --red:         #f85149;
            --red-dim:     #3d1010;
            --text-1:     #e6edf3;
            --text-2:     #8b949e;
            --text-3:     #484f58;
            --mono:        'DM Mono', monospace;
            --serif:       'Fraunces', Georgia, serif;
            --radius:      8px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text-1);
            font-family: var(--mono);
            font-size: 13px;
            line-height: 1.65;
            min-height: 100vh;
        }

        /* ── HEADER ──────────────────────────────────────────── */
        .site-header {
            border-bottom: 1px solid var(--border);
            padding: 40px 0 32px;
            text-align: center;
            background: linear-gradient(180deg, #111827 0%, var(--bg) 100%);
        }
        .site-header .kode-mata-kuliah {
            font-family: var(--mono);
            font-size: 11px;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 12px;
        }
        .site-header h1 {
            font-family: var(--serif);
            font-size: clamp(24px, 5vw, 40px);
            font-weight: 300;
            color: var(--text-1);
            letter-spacing: -.01em;
            line-height: 1.2;
        }
        .site-header h1 em {
            font-style: italic;
            color: var(--accent);
        }
        .site-header .subtitle {
            color: var(--text-2);
            margin-top: 8px;
            font-size: 12px;
        }
        .badge-row {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 20px;
        }
        .badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            letter-spacing: .1em;
            text-transform: uppercase;
            border: 1px solid;
        }
        .badge.green  { color: var(--accent); border-color: var(--accent); background: var(--accent-dim); }
        .badge.blue   { color: var(--blue);   border-color: var(--blue);   background: var(--blue-dim);   }
        .badge.amber  { color: var(--amber);  border-color: var(--amber);  background: var(--amber-dim);  }

        /* ── LAYOUT ──────────────────────────────────────────── */
        .container { max-width: 1100px; margin: 0 auto; padding: 40px 24px; }

        .section { margin-bottom: 48px; }
        .section-label {
            font-size: 10px;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--text-3);
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border);
        }
        .section-label span {
            color: var(--accent);
            margin-right: 6px;
        }

        /* ── GRID ────────────────────────────────────────────── */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 700px) { .grid-2 { grid-template-columns: 1fr; } }

        /* ── CARD ────────────────────────────────────────────── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-header {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--surface-2);
        }
        .card-header .dot { width: 10px; height: 10px; border-radius: 50%; }
        .card-header .dot.green  { background: var(--accent); }
        .card-header .dot.blue   { background: var(--blue);   }
        .card-header .dot.amber  { background: var(--amber);  }
        .card-header .title { font-size: 11px; color: var(--text-2); flex: 1; }
        .card-header .tag   { font-size: 10px; color: var(--text-3); background: var(--bg); padding: 2px 8px; border-radius: 4px; border: 1px solid var(--border); }
        .card-body { padding: 16px; }

        /* ── PREFORMATTED OUTPUT ─────────────────────────────── */
        pre {
            font-family: var(--mono);
            font-size: 12px;
            color: var(--text-2);
            white-space: pre-wrap;
            word-break: break-word;
            line-height: 1.7;
        }
        pre .hl-green  { color: var(--accent); }
        pre .hl-blue   { color: var(--blue); }
        pre .hl-amber  { color: var(--amber); }
        pre .hl-dim    { color: var(--text-3); }
        pre .hl-label  { color: var(--text-2); }

        /* ── STRUK ───────────────────────────────────────────── */
        .struk-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .struk-card pre {
            padding: 20px;
            color: var(--text-1);
            font-size: 11.5px;
        }

        /* ── ARSITEKTUR TABLE ────────────────────────────────── */
        .arch-table { width: 100%; border-collapse: collapse; }
        .arch-table th, .arch-table td {
            padding: 10px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
        }
        .arch-table th {
            font-size: 10px;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--text-3);
            background: var(--surface-2);
        }
        .arch-table tr:last-child td { border-bottom: none; }
        .arch-table td:first-child { font-family: var(--mono); color: var(--blue); }
        .arch-table .namespace-cell { color: var(--amber); }
        .arch-table .concept-pill {
            display: inline-block;
            padding: 1px 7px;
            border-radius: 20px;
            font-size: 10px;
            margin: 1px 2px;
            border: 1px solid;
        }
        .pill-green { color: var(--accent); border-color: var(--accent); }
        .pill-blue  { color: var(--blue);   border-color: var(--blue);   }
        .pill-amber { color: var(--amber);  border-color: var(--amber);  }
        .pill-red   { color: var(--red);    border-color: var(--red);    }

        /* ── KAMAR STATUS ────────────────────────────────────── */
        .kamar-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        @media (max-width: 600px) { .kamar-grid { grid-template-columns: 1fr; } }
        .kamar-item {
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 14px;
            background: var(--surface-2);
        }
        .kamar-item .kamar-nomor { font-size: 18px; color: var(--text-1); font-weight: 500; margin-bottom: 4px; }
        .kamar-item .kamar-tipe  { font-size: 11px; color: var(--text-3); margin-bottom: 10px; }
        .kamar-item .kamar-harga { font-size: 11px; color: var(--amber); margin-bottom: 8px; }
        .status-pill {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 10px;
        }
        .status-tersedia { background: var(--accent-dim); color: var(--accent); border: 1px solid var(--accent); }
        .status-terisi   { background: var(--red-dim);    color: var(--red);    border: 1px solid var(--red);    }

        /* ── FOOTER ──────────────────────────────────────────── */
        .site-footer {
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 24px;
            color: var(--text-3);
            font-size: 11px;
        }
        .site-footer strong { color: var(--text-2); }
    </style>
</head>
<body>

<!-- ══ HEADER ══════════════════════════════════════════════════ -->
<header class="site-header">
    <p class="kode-mata-kuliah">TTI1411 · Pemrograman Berorientasi Objek · Mini Projek</p>
    <h1>Sistem Manajemen <em>Rumah Sakit</em></h1>
    <p class="subtitle">Alfian &nbsp;·&nbsp; Akira &nbsp;·&nbsp; Galuh &nbsp;&nbsp;|&nbsp;&nbsp; PHP OOP — Upgrade dengan Abstract, Interface, Namespace & Autoloading</p>
    <div class="badge-row">
        <span class="badge green">Abstract Class</span>
        <span class="badge green">Interface</span>
        <span class="badge blue">Namespace</span>
        <span class="badge blue">Autoloading (PSR-4)</span>
        <span class="badge amber">5 Classes</span>
        <span class="badge amber">2 Inheritances</span>
        <span class="badge amber">Encapsulation</span>
        <span class="badge amber">Method Overriding</span>
    </div>
</header>

<div class="container">

    <!-- ══ ARSITEKTUR ══════════════════════════════════════════ -->
    <section class="section">
        <p class="section-label"><span>01</span> Arsitektur Kelas & Konsep OOP</p>
        <div class="card">
            <div class="card-header">
                <div class="dot amber"></div>
                <span class="title">Peta Class &amp; Namespace</span>
                <span class="tag">OOP Architecture</span>
            </div>
            <div class="card-body" style="padding:0">
                <table class="arch-table">
                    <thead>
                        <tr>
                            <th>Class / Interface</th>
                            <th>Namespace</th>
                            <th>Konsep Diterapkan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>«interface» Reportable</td>
                            <td class="namespace-cell">App\Contracts</td>
                            <td>
                                <span class="concept-pill pill-blue">Interface</span>
                            </td>
                        </tr>
                        <tr>
                            <td>«abstract» Person</td>
                            <td class="namespace-cell">App\Models</td>
                            <td>
                                <span class="concept-pill pill-red">Abstract Class</span>
                                <span class="concept-pill pill-blue">implements Reportable</span>
                                <span class="concept-pill pill-amber">Encapsulation</span>
                            </td>
                        </tr>
                        <tr>
                            <td>Dokter</td>
                            <td class="namespace-cell">App\Models</td>
                            <td>
                                <span class="concept-pill pill-green">Inheritance #1</span>
                                <span class="concept-pill pill-green">extends Person</span>
                                <span class="concept-pill pill-amber">parent::</span>
                                <span class="concept-pill pill-amber">Overriding</span>
                            </td>
                        </tr>
                        <tr>
                            <td>Pasien</td>
                            <td class="namespace-cell">App\Models</td>
                            <td>
                                <span class="concept-pill pill-green">Inheritance #2</span>
                                <span class="concept-pill pill-green">extends Person</span>
                                <span class="concept-pill pill-amber">parent::</span>
                                <span class="concept-pill pill-amber">Overriding</span>
                            </td>
                        </tr>
                        <tr>
                            <td>Kamar</td>
                            <td class="namespace-cell">App\Models</td>
                            <td>
                                <span class="concept-pill pill-amber">Encapsulation</span>
                            </td>
                        </tr>
                        <tr>
                            <td>Pendaftaran</td>
                            <td class="namespace-cell">App\Services</td>
                            <td>
                                <span class="concept-pill pill-blue">Polimorfisme</span>
                                <span class="concept-pill pill-blue">use Reportable</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- ══ LAPORAN INDIVIDU ══════════════════════════════════════ -->
    <section class="section">
        <p class="section-label"><span>02</span> Output Laporan via Polimorfisme (Interface Reportable)</p>
        <p style="color:var(--text-2); font-size:12px; margin-bottom:16px;">
            <code style="color:var(--blue)">Pendaftaran::cetakLaporan(Reportable $entity)</code> —
            method ini menerima Dokter <em>maupun</em> Pasien karena keduanya mengimplementasikan interface yang sama.
        </p>
        <div class="grid-2">
            <!-- Dokter 1 -->
            <div class="card">
                <div class="card-header">
                    <div class="dot blue"></div>
                    <span class="title">generateReport() → Dokter</span>
                    <span class="tag">Overriding #1</span>
                </div>
                <div class="card-body">
                    <pre><?= htmlspecialchars($laporanDokter1) ?></pre>
                </div>
            </div>
            <!-- Pasien 1 -->
            <div class="card">
                <div class="card-header">
                    <div class="dot green"></div>
                    <span class="title">generateReport() → Pasien</span>
                    <span class="tag">Overriding #2</span>
                </div>
                <div class="card-body">
                    <pre><?= htmlspecialchars($laporanPasien1) ?></pre>
                </div>
            </div>
            <!-- Dokter 2 -->
            <div class="card">
                <div class="card-header">
                    <div class="dot blue"></div>
                    <span class="title">generateReport() → Dokter</span>
                    <span class="tag">Overriding #1</span>
                </div>
                <div class="card-body">
                    <pre><?= htmlspecialchars($laporanDokter2) ?></pre>
                </div>
            </div>
            <!-- Pasien 2 -->
            <div class="card">
                <div class="card-header">
                    <div class="dot green"></div>
                    <span class="title">generateReport() → Pasien</span>
                    <span class="tag">Overriding #2</span>
                </div>
                <div class="card-body">
                    <pre><?= htmlspecialchars($laporanPasien2) ?></pre>
                </div>
            </div>
        </div>
    </section>

    <!-- ══ STRUK PENDAFTARAN ════════════════════════════════════ -->
    <section class="section">
        <p class="section-label"><span>03</span> Struk Pendaftaran (Output buatJanji)</p>
        <div class="grid-2">
            <?php foreach ($riwayat as $i => $rec): ?>
            <div class="struk-card">
                <div class="card-header" style="background: var(--surface);">
                    <div class="dot <?= $i === 0 ? 'amber' : 'green' ?>"></div>
                    <span class="title">Pendaftaran #<?= $i + 1 ?></span>
                    <span class="tag"><?= htmlspecialchars($rec['id_pendaftaran']) ?></span>
                </div>
                <pre><?= htmlspecialchars($sistem->cetakStruk($rec)) ?></pre>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ══ STATUS KAMAR ══════════════════════════════════════════ -->
    <section class="section">
        <p class="section-label"><span>04</span> Status Kamar (Encapsulation — $isTersedia private)</p>
        <div class="kamar-grid">
            <?php foreach ([$kamar1, $kamar2, $kamar3] as $k): ?>
            <div class="kamar-item">
                <div class="kamar-nomor"><?= htmlspecialchars($k->getNomor()) ?></div>
                <div class="kamar-tipe"><?= htmlspecialchars($k->getTipe()) ?></div>
                <div class="kamar-harga"><?= htmlspecialchars($k->getHargaFormatted()) ?>/malam</div>
                <span class="status-pill <?= $k->isTersedia() ? 'status-tersedia' : 'status-terisi' ?>">
                    <?= $k->isTersedia() ? '✓ Tersedia' : '✕ Terisi' ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ══ AUTOLOADING DEMO ══════════════════════════════════════ -->
    <section class="section">
        <p class="section-label"><span>05</span> Autoloading — Cara Kerja PSR-4</p>
        <div class="card">
            <div class="card-header">
                <div class="dot blue"></div>
                <span class="title">Terjemahan Class Name → File Path (otomatis)</span>
                <span class="tag">autoload.php</span>
            </div>
            <div class="card-body">
                <pre><?php
$demos = [
    'App\\Contracts\\Reportable'   => 'App/Contracts/Reportable.php',
    'App\\Models\\Person'          => 'App/Models/Person.php',
    'App\\Models\\Dokter'          => 'App/Models/Dokter.php',
    'App\\Models\\Pasien'          => 'App/Models/Pasien.php',
    'App\\Models\\Kamar'           => 'App/Models/Kamar.php',
    'App\\Services\\Pendaftaran'   => 'App/Services/Pendaftaran.php',
];
foreach ($demos as $class => $file):
    $exists = file_exists(__DIR__ . '/' . $file);
    $icon   = $exists ? '✅' : '❌';
    echo "{$icon}  " . str_pad($class, 38) . " → {$file}\n";
endforeach;
                ?></pre>
            </div>
        </div>
    </section>

</div><!-- /.container -->

<footer class="site-footer">
    <strong>Mini Projek PBO · TTI1411</strong> &nbsp;|&nbsp;
    Alfian, Akira, Galuh &nbsp;|&nbsp;
    Abstract · Interface · Namespace · Autoloading (PSR-4)
</footer>

</body>
</html>
