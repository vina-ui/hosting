<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Disposisi - E-Arsip Yonif 203</title>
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
        .font-mono-code { font-family: 'JetBrains Mono', monospace; }
        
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

        /* Taruh di file <style> paling bawah */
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
            /* Biar semua tabel bisa digeser di HP */
            table {
                display: block;
                width: 100%;
                overflow-x: auto;
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>

    <img src="<?= base_url('assets/img/bg-tni-v4.png') ?>" alt="Background TNI" class="bg-cover-img">

    <div style="position: relative; z-index: 20; flex-shrink: 0;">
        <?php $this->load->view('_sidebar', array('aktif' => 'disposisi')); ?>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('_topbar', array('judul' => 'Detail Disposisi')); ?>

        <main class="content-area custom-scrollbar">
            
            <div class="animate-enter" style="margin-bottom: 16px;">
                <a href="<?= base_url('index.php/disposisi') ?>" style="color: #4b5563; font-weight: 600; text-decoration: none; transition: 0.3s; font-size: 0.9rem;" onmouseover="this.style.color='#0f1712'" onmouseout="this.style.color='#4b5563'">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <div class="animate-enter">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 mb-6 rounded-r-lg"><?= html_escape($this->session->flashdata('success')) ?></div>
                <?php endif; ?>
            </div>

            <!-- Informasi Utama -->
            <div class="glass-panel animate-enter delay-100" style="margin-bottom: 24px; border-top: 3px solid #b8892f;">
                <h3 class="text-lg font-bold text-gold mb-4 border-b border-[#0f1712]/10 pb-3">Informasi Surat & Disposisi</h3>

                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; font-size: 0.9rem;">
                    <div>
                        <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">No. Surat</span>
                        <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= html_escape($disposisi['no_surat']) ?></p>
                    </div>
                    <div>
                        <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Pengirim</span>
                        <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= html_escape($disposisi['pengirim']) ?></p>
                    </div>
                    <div>
                        <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Tanggal Surat</span>
                        <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= !empty($disposisi['tanggal_surat']) ? date('d/m/Y', strtotime($disposisi['tanggal_surat'])) : '—' ?></p>
                    </div>
                    <div>
                        <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Tanggal Diterima</span>
                        <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= date('d/m/Y', strtotime($disposisi['tanggal_terima'])) ?></p>
                    </div>
                    <div style="grid-column: span 2;">
                        <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Perihal Surat</span>
                        <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= html_escape($disposisi['perihal_surat']) ?></p>
                    </div>
                </div>

                <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid rgba(0,0,0,0.1);">
                    <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Instruksi Pimpinan</span>
                    <p style="color: #1f2937; margin-top: 8px; white-space: pre-line; font-size: 0.95rem; line-height: 1.6;"><?= html_escape($disposisi['instruksi']) ?></p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 24px; padding-top: 16px; border-top: 1px solid rgba(0,0,0,0.1); font-size: 0.9rem;">
                    <div>
                        <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Penanggung Jawab</span>
                        <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= html_escape($disposisi['nama_penanggung']) ?></p>
                    </div>
                    <div>
                        <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Tanggal Disposisi</span>
                        <p style="font-weight: 600; color: #0f1712; margin-top: 4px;"><?= date('d/m/Y', strtotime($disposisi['tanggal_disposisi'])) ?></p>
                    </div>
                    <div>
                        <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Tenggat</span>
                        <p style="font-weight: 600; margin-top: 4px; <?= (!empty($disposisi['tenggat']) && $disposisi['status'] !== 'Selesai' && $disposisi['tenggat'] < date('Y-m-d')) ? 'color: #dc2626;' : 'color: #0f1712;' ?>">
                            <?= !empty($disposisi['tenggat']) ? date('d/m/Y', strtotime($disposisi['tenggat'])) : '—' ?>
                            <?php if (!empty($disposisi['tenggat']) && $disposisi['status'] !== 'Selesai' && $disposisi['tenggat'] < date('Y-m-d')): ?>
                                <span style="font-size: 0.65rem; background: rgba(220,38,38,0.1); padding: 2px 6px; border-radius: 4px; color: #dc2626; margin-left: 8px; border: 1px solid rgba(220,38,38,0.2);">Terlambat</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div>
                        <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Status</span>
                        <p style="margin-top: 4px;">
                            <?php $st = $disposisi['status'];
                                if ($st === 'Menunggu') { $badge = 'background: rgba(234,179,8,0.15); color: #ca8a04; border: 1px solid rgba(234,179,8,0.3);'; }
                                elseif ($st === 'Diproses') { $badge = 'background: rgba(37,99,235,0.15); color: #2563eb; border: 1px solid rgba(37,99,235,0.3);'; }
                                else { $badge = 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);'; }
                            ?>
                            <span style="font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 4px; <?= $badge ?>"><?= html_escape($st) ?></span>
                        </p>
                    </div>
                    <div style="grid-column: span 2;">
                        <span style="color: #6b7280; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Hasil Tindak Lanjut</span>
                        <p style="color: #1f2937; margin-top: 8px; white-space: pre-line;"><?= $disposisi['hasil'] ? html_escape($disposisi['hasil']) : '<span style="color:#9ca3af; font-style:italic;">Belum ada</span>' ?></p>
                    </div>
                </div>

                <?php if (user_can('disposisi', 'edit')): ?>
                    <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid rgba(0,0,0,0.1); display: flex; gap: 12px;">
                        <a href="<?= base_url('index.php/disposisi/edit/' . $disposisi['id_disposisi']) ?>" class="btn-gold" style="padding: 10px 20px; font-size: 0.8rem;">
                            Edit Disposisi
                        </a>
                        <button type="button"
                            onclick="bukaModalHapus(<?= html_escape(json_encode(base_url('index.php/disposisi/hapus/' . $disposisi['id_disposisi']))) ?>, 'Hapus Disposisi?', 'Disposisi ini beserta seluruh riwayat prosesnya akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.')"
                            style="background: rgba(220,38,38,0.1); color: #dc2626; border: 1px solid rgba(220,38,38,0.3); font-weight: 800; padding: 10px 20px; border-radius: 8px; cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px; font-size: 0.8rem;" onmouseover="this.style.background='rgba(220,38,38,0.2)'" onmouseout="this.style.background='rgba(220,38,38,0.1)'">
                            Hapus
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Riwayat Proses -->
            <div class="glass-panel animate-enter delay-100" style="border-top: 3px solid #6b7280;">
                <h3 class="text-lg font-bold text-gold mb-4 border-b border-[#0f1712]/10 pb-3">Riwayat Proses</h3>
                <?php if (!empty($riwayat)): ?>
                    <ul style="padding: 0; margin: 0; list-style: none;">
                        <?php foreach ($riwayat as $r): ?>
                            <li style="border-left: 2px solid #b8892f; padding-left: 16px; margin-bottom: 20px;">
                                <p style="font-size: 0.9rem; font-weight: 600; color: #0f1712; margin: 0;"><?= html_escape($r['aksi']) ?></p>
                                <p style="font-size: 0.75rem; color: #6b7280; margin: 4px 0;">
                                    <?= date('d/m/Y H:i', strtotime($r['waktu'])) ?>
                                    &mdash; oleh <span style="color: #4b5563; font-weight: 600;"><?= html_escape($r['username'] ? $r['username'] : 'sistem') ?></span>
                                </p>
                                <?php if (!empty($r['catatan'])): ?>
                                    <p style="font-size: 0.85rem; color: #4b5563; margin: 6px 0 0 0; background: rgba(0,0,0,0.03); padding: 8px 12px; border-radius: 6px;"><?= html_escape($r['catatan']) ?></p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p style="color: #6b7280; font-size: 0.9rem;">Belum ada riwayat.</p>
                <?php endif; ?>
            </div>

        </main>
    </div>

    <!-- Modal Konfirmasi Hapus (dipakai bersama) -->
    <?php $this->load->view('_modal_hapus'); ?>

</body>
</html>