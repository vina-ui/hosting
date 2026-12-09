<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Arsip Yonif 203</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.1"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        /* RESET & DASAR */
        * { box-sizing: border-box; }
        body {
            margin: 0; padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: #d3d1c1;
            color: #1f2937;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .font-militer { font-family: 'Black Ops One', sans-serif; }
        .font-mono-code { font-family: 'JetBrains Mono', monospace; }

        .bg-cover-img {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 10;
            min-width: 0;
        }
        
        .content-area {
            padding: 24px;
            flex: 1;
            overflow-y: auto;
        }

        /* GRID KPI (Desktop) */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }
        
        @media (max-width: 1024px) { .kpi-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .kpi-grid { grid-template-columns: 1fr; } }

        /* ANIMASI */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-enter { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .delay-100 { animation-delay: 100ms; opacity: 0; }
        .delay-200 { animation-delay: 200ms; opacity: 0; }
        .delay-300 { animation-delay: 300ms; opacity: 0; }

        .glass-panel {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-radius: 12px;
            padding: 20px;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .glass-panel:hover {
            background: rgba(255, 255, 255, 0.8);
            border-color: #d4af37;
            transform: translateY(-2px);
            box-shadow: 0 10px 40px 0 rgba(0, 0, 0, 0.15);
        }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(15, 23, 18, 0.2); border-radius: 4px; }

        .text-gold {
            background: linear-gradient(to right, #b8892f, #d4af37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .chart-container { position: relative; width: 100%; height: 280px; }
        .chart-container-sm { position: relative; width: 100%; height: 200px; }

        .card-flex {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        /* ==== FIX MOBILE RESPONSIVE (BIAR KE BAWAH) ==== */
        @media screen and (max-width: 1024px) {
            body {
                flex-direction: column !important;
                overflow-x: hidden !important;
            }
            .main-wrapper {
                width: 100% !important;
                margin-left: 0 !important;
            }
            .content-area {
                padding: 16px !important;
            }

            /* KUNCI UTAMA: Paksa semua .kpi-grid jadi 1 kolom */
            .kpi-grid {
                display: flex !important;
                flex-direction: column !important;
                grid-template-columns: 1fr !important;
                gap: 16px !important;
            }

            /* Perkecil tinggi grafik biar ga kepanjangan di HP */
            .chart-container { height: 220px !important; }
            .chart-container-sm { height: 180px !important; }

            /* Tabel bisa digeser */
            table {
                display: block;
                width: 100%;
                overflow-x: auto;
                white-space: nowrap;
            }
            
            /* Container aktivitas jangan terlalu tinggi di HP */
            .glass-panel[style*="height: 350px"] {
                height: auto !important;
                max-height: 300px;
            }
        }
    </style>
</head>
<body>

    <img src="<?= base_url('assets/img/bg-tni-v4.png') ?>" alt="Background TNI" class="bg-cover-img">

    <div style="position: relative; z-index: 20; flex-shrink: 0;">
        <?php $this->load->view('_sidebar', array('aktif' => 'dashboard')); ?>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('_topbar', array('judul' => 'Command Center')); ?>

        <main class="content-area custom-scrollbar">

            <!-- ============ RINGKASAN (KPI) ============ -->
            <section class="animate-enter">
                <div class="kpi-grid">
                    <!-- Kartu 1: Surat Masuk -->
                    <a href="<?= base_url('index.php/surat') ?>" class="glass-panel">
                        <div class="card-flex">
                            <div>
                                <p style="font-size: 0.875rem; font-weight: 600; color: #4b5563; margin: 0 0 8px 0;">Total Surat Masuk</p>
                                <p class="font-mono-code" style="font-size: 2.25rem; font-weight: bold; color: #0f1712; margin: 0;"><?= (int) $total_surat_masuk ?></p>
                                <p style="font-size: 0.75rem; color: #6b7280; margin: 8px 0 0 0;"><span style="font-weight: 600; color: #2563eb;"><?= (int) $masuk_bulan_ini ?></span> diterima bulan ini</p>
                            </div>
                            <span style="padding: 12px; background: rgba(37, 99, 235, 0.15); border: 1px solid rgba(37, 99, 235, 0.3); color: #2563eb; border-radius: 8px;">
                                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                            </span>
                        </div>
                    </a>

                    <!-- Kartu 2: Surat Keluar -->
                    <a href="<?= base_url('index.php/surat_keluar') ?>" class="glass-panel">
                        <div class="card-flex">
                            <div>
                                <p style="font-size: 0.875rem; font-weight: 600; color: #4b5563; margin: 0 0 8px 0;">Total Surat Keluar</p>
                                <p class="font-mono-code" style="font-size: 2.25rem; font-weight: bold; color: #0f1712; margin: 0;"><?= (int) $total_surat_keluar ?></p>
                                <p style="font-size: 0.75rem; color: #6b7280; margin: 8px 0 0 0;"><span style="font-weight: 600; color: #059669;"><?= (int) $keluar_bulan_ini ?></span> dikeluarkan bulan ini</p>
                            </div>
                            <span style="padding: 12px; background: rgba(5, 150, 105, 0.15); border: 1px solid rgba(5, 150, 105, 0.3); color: #059669; border-radius: 8px;">
                                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                            </span>
                        </div>
                    </a>

                    <!-- Kartu 3: Belum Didisposisi -->
                    <a href="<?= base_url('index.php/surat') ?>" class="glass-panel">
                        <div class="card-flex">
                            <div>
                                <p style="font-size: 0.875rem; font-weight: 600; color: #4b5563; margin: 0 0 8px 0;">Belum Didisposisi</p>
                                <p class="font-mono-code" style="font-size: 2.25rem; font-weight: bold; color: #ea580c; margin: 0;"><?= (int) $belum_disposisi ?></p>
                                <p style="font-size: 0.75rem; color: #6b7280; margin: 8px 0 0 0;">surat masuk belum diarahkan</p>
                            </div>
                            <span style="padding: 12px; background: rgba(234, 88, 12, 0.15); border: 1px solid rgba(234, 88, 12, 0.3); color: #ea580c; border-radius: 8px;">
                                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-3l-6.92-12a2 2 0 00-3.48 0l-6.92 12a2 2 0 001.74 3z" /></svg>
                            </span>
                        </div>
                    </a>

                    <!-- Kartu 4: Disposisi Terlambat -->
                    <a href="<?= base_url('index.php/monitoring?filter=terlambat') ?>" class="glass-panel">
                        <div class="card-flex">
                            <div>
                                <p style="font-size: 0.875rem; font-weight: 600; color: #4b5563; margin: 0 0 8px 0;">Disposisi Terlambat</p>
                                <p class="font-mono-code" style="font-size: 2.25rem; font-weight: bold; color: #dc2626; margin: 0;"><?= (int) $tl_terlambat ?></p>
                                <p style="font-size: 0.75rem; color: #6b7280; margin: 8px 0 0 0;">dari <?= (int) $total_disposisi ?> disposisi</p>
                            </div>
                            <span style="padding: 12px; background: rgba(220, 38, 38, 0.15); border: 1px solid rgba(220, 38, 38, 0.3); color: #dc2626; border-radius: 8px;">
                                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </span>
                        </div>
                    </a>
                </div>
            </section>

            <!-- ============ GRAFIK BARIS 1 ============ -->
            <div class="kpi-grid animate-enter delay-100" style="grid-template-columns: 2fr 1fr; margin-bottom: 24px;">
                <div class="glass-panel">
                    <h3 class="text-gold">Tren Surat 6 Bulan Terakhir</h3>
                    <p style="font-size: 0.75rem; color: #6b7280; margin-bottom: 16px;">Jumlah surat masuk dan surat keluar per bulan.</p>
                    <div class="chart-container"><canvas id="grafikTren"></canvas></div>
                </div>
                <div class="glass-panel" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h3 class="text-gold">Status Disposisi</h3>
                        <p style="font-size: 0.75rem; color: #6b7280; margin-bottom: 16px;">Posisi tindak lanjut seluruh disposisi.</p>
                        <div class="chart-container-sm" style="display: flex; align-items: center; justify-content: center;">
                            <canvas id="grafikDisposisi"></canvas>
                            <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none;">
                                <span class="font-mono-code" style="font-size: 1.875rem; font-weight: bold; color: #0f1712;"><?= (int) $total_disposisi ?></span>
                                <span style="font-size: 0.75rem; color: #6b7280;">disposisi</span>
                            </div>
                        </div>
                    </div>
                    <ul style="margin-top: 16px; padding: 0; list-style: none; font-size: 0.875rem;">
                        <li style="display: flex; justify-content: space-between; margin-bottom: 8px;"><span style="color: #4b5563;"><span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: #facc15; margin-right: 8px;"></span>Menunggu</span><span style="font-weight: 600; color: #0f1712;"><?= (int) $tl_menunggu ?></span></li>
                        <li style="display: flex; justify-content: space-between;"><span style="color: #4b5563;"><span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: #4ade80; margin-right: 8px;"></span>Selesai</span><span style="font-weight: 600; color: #0f1712;"><?= (int) $tl_selesai ?></span></li>
                    </ul>
                </div>
            </div>

            <!-- ============ GRAFIK BARIS 2 ============ -->
            <div class="kpi-grid animate-enter delay-200" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 24px;">
                <div class="glass-panel">
                    <h3 class="text-gold">Surat per Kategori</h3>
                    <p style="font-size: 0.75rem; color: #6b7280; margin-bottom: 16px;">Gabungan surat masuk dan surat keluar.</p>
                    <div class="chart-container"><canvas id="grafikKategori"></canvas></div>
                </div>
                <div class="glass-panel" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h3 class="text-gold">Status Surat Masuk</h3>
                        <p style="font-size: 0.75rem; color: #6b7280; margin-bottom: 16px;">Diperbarui otomatis mengikuti disposisi.</p>
                        <div class="chart-container-sm"><canvas id="grafikStatus"></canvas></div>
                    </div>
                    <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid rgba(0,0,0,0.1);">
                        <p style="font-size: 0.75rem; font-weight: 600; color: #4b5563; margin-bottom: 8px;">Status Surat Keluar</p>
                        <div style="display: flex; gap: 8px; font-size: 0.875rem;">
                            <span style="display: inline-flex; align-items: center; gap: 8px; padding: 4px 12px; border-radius: 9999px; background: rgba(234, 179, 8, 0.15); border: 1px solid rgba(234, 179, 8, 0.3); color: #ca8a04; font-weight: 600;">Draft <span style="color: #0f1712;"><?= (int) $grafik['status']['keluar'][0] ?></span></span>
                            <span style="display: inline-flex; align-items: center; gap: 8px; padding: 4px 12px; border-radius: 9999px; background: rgba(5, 150, 105, 0.15); border: 1px solid rgba(5, 150, 105, 0.3); color: #059669; font-weight: 600;">Terkirim <span style="color: #0f1712;"><?= (int) $grafik['status']['keluar'][1] ?></span></span>
                        </div>
                    </div>
                </div>
                <div class="glass-panel">
                    <h3 class="text-gold">Tenggat Terdekat</h3>
                    <p style="font-size: 0.75rem; color: #6b7280; margin-bottom: 16px;">Disposisi yang belum selesai.</p>
                    <?php if (!empty($tenggat_terdekat)): ?>
                        <ul style="padding: 0; margin: 0; list-style: none;">
                            <?php foreach ($tenggat_terdekat as $t):
                                $hari = (int) round((strtotime($t['tenggat']) - strtotime(date('Y-m-d'))) / 86400);
                                if ($hari < 0)      { $ket = 'Telat ' . abs($hari) . ' hr'; $kls = 'background: rgba(220,38,38,0.15); color: #dc2626; border: 1px solid rgba(220,38,38,0.3);'; }
                                elseif ($hari === 0) { $ket = 'Hari ini';                          $kls = 'background: rgba(234,88,12,0.15); color: #ea580c; border: 1px solid rgba(234,88,12,0.3);'; }
                                elseif ($hari <= 3)  { $ket = $hari . ' hr lagi';                $kls = 'background: rgba(234,88,12,0.15); color: #ea580c; border: 1px solid rgba(234,88,12,0.3);'; }
                                else                 { $ket = $hari . ' hr lagi';                $kls = 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);'; }
                            ?>
                            <li style="padding: 12px 0; border-bottom: 1px solid rgba(0,0,0,0.05);">
                                <a href="<?= base_url('index.php/disposisi/detail/' . (int) $t['id_disposisi']) ?>" style="text-decoration: none; color: inherit; display: block;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                                        <span style="font-size: 0.875rem; font-weight: bold; color: #0f1712;"><?= html_escape($t['no_surat']) ?></span>
                                        <span style="font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 4px; <?= $kls ?>"><?= $ket ?></span>
                                    </div>
                                    <p style="font-size: 0.75rem; color: #4b5563; margin: 4px 0 0 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= html_escape($t['perihal']) ?></p>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p style="font-size: 0.875rem; color: #6b7280; text-align: center; padding: 24px 0;">Semua disposisi sudah selesai.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ============ TABEL & AKTIVITAS ============ -->
            <div class="kpi-grid animate-enter delay-300" style="grid-template-columns: 2fr 1fr; padding-bottom: 32px;">
                <div>
                    <h3 class="text-gold" style="margin-bottom: 12px;">5 Surat Masuk Terbaru</h3>
                    <div class="glass-panel" style="padding: 0; overflow: hidden;">
                        <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
                            <thead style="background: rgba(255, 255, 255, 0.4); color: #0f1712; border-bottom: 1px solid rgba(0,0,0,0.1);">
                                <tr>
                                    <th style="padding: 12px 16px; font-weight: 600;">Tanggal</th>
                                    <th style="padding: 12px 16px; font-weight: 600;">No. Surat</th>
                                    <th style="padding: 12px 16px; font-weight: 600;">Pengirim</th>
                                    <th style="padding: 12px 16px; font-weight: 600;">Perihal</th>
                                    <th style="padding: 12px 16px; font-weight: 600;">Status</th>
                                </tr>
                            </thead>
                            <tbody style="color: #4b5563;">
                                <?php if (!empty($surat_terbaru)): ?>
                                    <?php foreach ($surat_terbaru as $row):
                                        $badge = array('Baru' => 'background: rgba(37,99,235,0.15); color: #2563eb; border: 1px solid rgba(37,99,235,0.3);', 'Didisposisi' => 'background: rgba(147,51,234,0.15); color: #9333ea; border: 1px solid rgba(147,51,234,0.3);', 'Diproses' => 'background: rgba(234,179,8,0.15); color: #ca8a04; border: 1px solid rgba(234,179,8,0.3);', 'Selesai' => 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);');
                                        $kls_status = isset($badge[$row['status']]) ? $badge[$row['status']] : 'background: #e5e7eb; color: #374151; border: 1px solid #d1d5db;';
                                    ?>
                                    <tr style="border-bottom: 1px solid rgba(0,0,0,0.05);">
                                        <td style="padding: 12px 16px; white-space: nowrap; color: #6b7280;"><?= date('d/m/Y', strtotime($row['tanggal_terima'])) ?></td>
                                        <td style="padding: 12px 16px; font-weight: bold; color: #0f1712; white-space: nowrap;"><?= html_escape($row['no_surat']) ?></td>
                                        <td style="padding: 12px 16px;"><?= html_escape($row['pengirim']) ?></td>
                                        <td style="padding: 12px 16px; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= html_escape($row['perihal']) ?></td>
                                        <td style="padding: 12px 16px;"><span style="font-size: 0.75rem; font-weight: 600; padding: 2px 8px; border-radius: 4px; <?= $kls_status ?>"><?= html_escape($row['status']) ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" style="padding: 24px; text-align: center; color: #6b7280;">Belum ada data surat masuk.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-gold" style="margin-bottom: 12px;">Aktivitas Terbaru</h3>
                    <div class="glass-panel custom-scrollbar" style="height: 350px; overflow-y: auto; padding: 20px;">
                        <?php if (!empty($aktivitas_terbaru)): ?>
                            <ul style="padding: 0; margin: 0; list-style: none;">
                                <?php foreach ($aktivitas_terbaru as $a): ?>
                                    <li style="border-left: 2px solid #d4af37; padding-left: 12px; margin-bottom: 16px;">
                                        <p style="font-size: 0.875rem; color: #0f1712; font-weight: 600; margin: 0 0 4px 0;"><?= html_escape($a['aksi']) ?></p>
                                        <p style="font-size: 11px; color: #6b7280; margin: 0;">
                                            <?= date('d/m/Y H:i', strtotime($a['waktu'])) ?> &mdash;
                                            <span style="color: #4b5563; font-weight: 600;"><?= html_escape($a['username'] ? $a['username'] : 'sistem') ?></span>
                                        </p>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p style="color: #6b7280; font-size: 0.875rem; text-align: center; margin-top: 16px;">Belum ada aktivitas.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- SCRIPT GRAFIK -->
    <script>
    (function () {
        if (typeof Chart === 'undefined') { return; }

        var G = <?= json_encode($grafik, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        var WARNA_MASUK = '#2563eb';
        var WARNA_KELUAR = '#059669';
        var WARNA_TEXT = '#4b5563';

        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.font.size = 12;
        Chart.defaults.color = WARNA_TEXT;

        var legendKecil = {
            position: 'top', align: 'end',
            labels: { usePointStyle: true, boxWidth: 8, boxHeight: 8, padding: 14, color: '#0f1712' }
        };
        var sumbuY = { 
            beginAtZero: true, 
            ticks: { precision: 0, color: WARNA_TEXT }, 
            grid: { color: 'rgba(0,0,0,0.05)' }, 
            border: { display: false } 
        };
        var sumbuX = {
            ticks: { color: WARNA_TEXT },
            grid: { display: false }, 
            border: { display: false }
        };

        new Chart(document.getElementById('grafikTren'), {
            type: 'line',
            data: {
                labels: G.tren.label,
                datasets: [
                    { label: 'Surat Masuk',  data: G.tren.masuk,  borderColor: WARNA_MASUK,  backgroundColor: 'rgba(37,99,235,.1)', fill: true,  tension: .3, borderWidth: 3, pointRadius: 3, pointBackgroundColor: WARNA_MASUK },
                    { label: 'Surat Keluar', data: G.tren.keluar, borderColor: WARNA_KELUAR, backgroundColor: 'rgba(5,150,105,.1)', fill: true, tension: .3, borderWidth: 3, pointRadius: 3, pointBackgroundColor: WARNA_KELUAR, borderDash: [5, 5] }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: legendKecil },
                scales: { y: sumbuY, x: sumbuX }
            }
        });

        new Chart(document.getElementById('grafikDisposisi'), {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Selesai'],
                datasets: [{ data: G.disposisi, backgroundColor: ['#facc15', '#4ade80'], borderColor: 'rgba(255,255,255,0.8)', borderWidth: 4 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '75%',
                plugins: { legend: { display: false } }
            }
        });

        new Chart(document.getElementById('grafikKategori'), {
            type: 'bar',
            data: {
                labels: G.kategori.label,
                datasets: [
                    { label: 'Masuk',  data: G.kategori.masuk,  backgroundColor: WARNA_MASUK,  borderRadius: 4 },
                    { label: 'Keluar', data: G.kategori.keluar, backgroundColor: WARNA_KELUAR, borderRadius: 4 }
                ]
            },
            options: {
                indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                plugins: { legend: legendKecil },
                scales: {
                    x: { stacked: true, beginAtZero: true, ticks: { precision: 0, color: WARNA_TEXT }, grid: { color: 'rgba(0,0,0,0.05)' }, border: { display: false } },
                    y: { stacked: true, grid: { display: false }, border: { display: false }, ticks: { color: WARNA_TEXT } }
                }
            }
        });

        new Chart(document.getElementById('grafikStatus'), {
            type: 'bar',
            data: {
                labels: ['Baru', 'Didisposisi', 'Diproses', 'Selesai'],
                datasets: [{ data: G.status.masuk, backgroundColor: ['#2563eb', '#9333ea', '#ca8a04', '#059669'], borderRadius: 4 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: sumbuY, x: sumbuX }
            }
        });
    })();
    </script>
</body>
</html>