<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Arsip - E-Arsip Yonif 203</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.1"></script>
    <style>
        body {
            margin: 0; padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: #d3d1c1;
            color: #1f2937;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }
        .bg-cover-img {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            object-fit: cover; z-index: -1;
        }

        .main-wrapper { flex: 1; display: flex; flex-direction: column; position: relative; z-index: 10; min-width: 0; }
        .content-area { padding: 24px; flex: 1; overflow-y: auto; }

        .glass-panel {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-radius: 12px;
            padding: 32px;
        }
        .glass-panel:hover {
            border-color: #d4af37;
            box-shadow: 0 10px 40px 0 rgba(0, 0, 0, 0.15);
        }
        .text-gold {
            background: linear-gradient(to right, #b8892f, #d4af37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(15, 23, 18, 0.2); border-radius: 4px; }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-enter { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .delay-100 { animation-delay: 100ms; opacity: 0; }

        .btn-gold {
            background: linear-gradient(90deg, #b8892f, #d4af37); color: #fff; font-weight: 800;
            padding: 10px 24px; border-radius: 8px; border: none; cursor: pointer; transition: 0.3s;
            text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem; text-decoration: none; display: inline-block;
        }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(184,137,47,0.3); }

        /* ==== CSS MOBILE RESPONSIVE (DITARUH DI SINI) ==== */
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
            /* Ubah grid 2 kolom jadi 1 kolom di HP */
            .glass-panel > div[style*="grid-template-columns: repeat(2, 1fr)"] {
                grid-template-columns: 1fr !important;
            }
            /* Sesuaikan elemen yang span 2 kolom */
            .glass-panel > div > div[style*="grid-column: span 2"] {
                grid-column: span 1 !important;
            }
            /* Biar label jadi numpuk atas bawah */
            .glass-panel p span[style*="width: 150px"] {
                display: block !important;
                width: 100% !important;
                margin-bottom: 4px;
            }
        }
    </style>
</head>
<body>

    <img src="<?= base_url('assets/img/bg-tni-v4.png') ?>" alt="Background TNI" class="bg-cover-img">

    <div style="position: relative; z-index: 20; flex-shrink: 0;">
        <?php $this->load->view('_sidebar', array('aktif' => 'arsip')); ?>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('_topbar', array('judul' => 'Detail Arsip Surat ' . ($jenis === 'masuk' ? 'Masuk' : 'Keluar'))); ?>

        <main class="content-area custom-scrollbar">

            <div class="animate-enter" style="margin-bottom: 16px;">
                <a href="<?= base_url('index.php/arsip') ?>" style="color: #4b5563; font-weight: 600; text-decoration: none; transition: 0.3s; font-size: 0.9rem;" onmouseover="this.style.color='#b8892f'" onmouseout="this.style.color='#4b5563'">
                    &larr; Kembali ke Arsip
                </a>
            </div>

            <!-- Panel Informasi Surat -->
            <div class="glass-panel animate-enter delay-100" style="margin-bottom: 24px; border-top: 2px solid #b8892f;">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; font-size: 0.9rem;">
                    <div>
                        <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">No. Surat</span>
                        <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= html_escape($surat['no_surat']) ?></p>
                    </div>

                    <?php if ($jenis === 'masuk'): ?>
                        <div>
                            <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Pengirim</span>
                            <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= html_escape($surat['pengirim']) ?></p>
                        </div>
                        <div>
                            <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Tanggal Surat</span>
                            <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= !empty($surat['tanggal_surat']) ? date('d/m/Y', strtotime($surat['tanggal_surat'])) : '—' ?></p>
                        </div>
                        <div>
                            <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Tanggal Diterima</span>
                            <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= date('d/m/Y', strtotime($surat['tanggal_terima'])) ?></p>
                        </div>
                    <?php else: ?>
                        <div>
                            <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Tujuan / Penerima</span>
                            <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= html_escape($surat['tujuan']) ?></p>
                        </div>
                        <div>
                            <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Tanggal Keluar</span>
                            <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= date('d/m/Y', strtotime($surat['tanggal_keluar'])) ?></p>
                        </div>
                        <div>
                            <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Keterangan</span>
                            <p style="color: #4b5563; margin-top: 4px;"><?= $surat['keterangan'] ? html_escape($surat['keterangan']) : '—' ?></p>
                        </div>
                    <?php endif; ?>

                    <div>
                        <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Status</span>
                        <p style="margin-top: 4px;">
                            <?php $st = $surat['status'];
                                if ($jenis === 'masuk') {
                                    if ($st === 'Baru') { $badge = 'background: rgba(59,130,246,0.15); color: #2563eb; border: 1px solid rgba(59,130,246,0.3);'; }
                                    elseif ($st === 'Didisposisi') { $badge = 'background: rgba(168,85,247,0.15); color: #7c3aed; border: 1px solid rgba(168,85,247,0.3);'; }
                                    elseif ($st === 'Diproses') { $badge = 'background: rgba(234,179,8,0.15); color: #ca8a04; border: 1px solid rgba(234,179,8,0.3);'; }
                                    else { $badge = 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);'; }
                                } else {
                                    if ($st === 'Draft') { $badge = 'background: rgba(234,179,8,0.15); color: #ca8a04; border: 1px solid rgba(234,179,8,0.3);'; }
                                    else { $badge = 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);'; }
                                } ?>
                            <span style="font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 4px; <?= $badge ?>"><?= html_escape($st) ?></span>
                        </p>
                    </div>

                    <div style="grid-column: span 2;">
                        <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Perihal</span>
                        <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= html_escape($surat['perihal']) ?></p>
                    </div>

                    <?php if ($jenis === 'masuk' && !empty($surat['ringkasan'])): ?>
                        <div style="grid-column: span 2;">
                            <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Ringkasan</span>
                            <p style="color: #4b5563; margin-top: 4px; white-space: pre-line;"><?= html_escape($surat['ringkasan']) ?></p>
                        </div>
                    <?php endif; ?>

                    <div style="grid-column: span 2;">
                        <span style="color: #6b7280; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">File Scan</span>
                        <p style="margin-top: 8px;">
                            <a href="<?= base_url('index.php/' . ($jenis === 'masuk' ? 'surat/download/' . $surat['id_surat'] : 'surat_keluar/download/' . $surat['id_surat_keluar'])) ?>" target="_blank" class="btn-gold" style="padding: 8px 16px; font-size: 0.75rem;">
                                Buka / Unduh Dokumen
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Panel Disposisi (Jika Surat Masuk) -->
            <?php if ($jenis === 'masuk'): ?>
                <div class="glass-panel animate-enter delay-100" style="border-top: 2px solid #7c3aed;">
                    <h3 class="text-gold" style="font-size: 1.1rem; margin-bottom: 16px; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 12px;">Disposisi Surat Ini</h3>
                    <?php if (!empty($disposisi)): ?>
                        <div style="font-size: 0.9rem; display: flex; flex-direction: column; gap: 12px;">
                            <p><span style="color: #6b7280; display: inline-block; width: 150px;">Instruksi:</span> <span style="color: #0f1712;"><?= html_escape($disposisi['instruksi']) ?></span></p>
                            <p><span style="color: #6b7280; display: inline-block; width: 150px;">Penanggung Jawab:</span> <span style="color: #0f1712; font-weight: 600;"><?= html_escape($disposisi['nama_penanggung']) ?></span></p>
                            <p><span style="color: #6b7280; display: inline-block; width: 150px;">Tenggat:</span> <span style="color: #0f1712;"><?= !empty($disposisi['tenggat']) ? date('d/m/Y', strtotime($disposisi['tenggat'])) : '—' ?></span></p>
                            <p><span style="color: #6b7280; display: inline-block; width: 150px;">Status:</span> <span style="color: #0f1712; font-weight: 600;"><?= html_escape($disposisi['status']) ?></span></p>
                            <div style="margin-top: 12px;">
                                <a href="<?= base_url('index.php/disposisi/detail/' . $disposisi['id_disposisi']) ?>" style="color: #2563eb; font-weight: 600; text-decoration: underline; font-size: 0.85rem;" onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#2563eb'">Lihat detail & riwayat disposisi &rarr;</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <p style="color: #6b7280; font-size: 0.9rem;">Surat ini belum pernah didisposisi.</p>
                        <?php if (user_can('disposisi', 'create')): ?>
                            <a href="<?= base_url('index.php/disposisi/tambah/' . $surat['id_surat']) ?>" class="btn-gold" style="margin-top: 16px; padding: 8px 20px; font-size: 0.8rem;">
                                Buat Disposisi untuk Surat Ini
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Panel Riwayat (Jika Surat Keluar) -->
            <?php if ($jenis === 'keluar'): ?>
                <div class="glass-panel animate-enter delay-100" style="border-top: 2px solid #6b7280;">
                    <h3 class="text-gold" style="font-size: 1.1rem; margin-bottom: 16px; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 12px;">Riwayat Proses</h3>
                    <?php if (!empty($riwayat)): ?>
                        <ul style="padding: 0; margin: 0; list-style: none;">
                            <?php foreach ($riwayat as $r): ?>
                                <li style="border-left: 2px solid #b8892f; padding-left: 16px; margin-bottom: 20px;">
                                    <p style="font-size: 0.9rem; font-weight: 600; color: #0f1712; margin: 0;"><?= html_escape($r['aksi']) ?></p>
                                    <p style="font-size: 0.75rem; color: #6b7280; margin: 4px 0;">
                                        <?= date('d/m/Y H:i', strtotime($r['waktu'])) ?>
                                        &mdash; oleh <span style="color: #4b5563;"><?= html_escape($r['username'] ? $r['username'] : 'sistem') ?></span>
                                    </p>
                                    <?php if (!empty($r['catatan'])): ?>
                                        <p style="font-size: 0.85rem; color: #4b5563; margin: 6px 0 0 0; background: rgba(0,0,0,0.03); padding: 8px 12px; border-radius: 6px;"><?= html_escape($r['catatan']) ?></p>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p style="color: #6b7280; font-size: 0.9rem;">Belum ada riwayat untuk surat ini.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </main>
    </div>

</body>
</html>