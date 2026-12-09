<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Revisi Surat - E-Arsip Yonif 203</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.1"></script>
    <style>
        body { margin:0; padding:0; font-family:'Inter',sans-serif; background:#d3d1c1; color:#1f2937; display:flex; min-height:100vh; overflow-x:hidden; }
        .bg-cover-img { position:fixed; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:-1; }
        .main-wrapper { flex:1; display:flex; flex-direction:column; position:relative; z-index:10; min-width:0; }
        .content-area { padding:24px; flex:1; overflow-y:auto; display:flex; justify-content:center; align-items:flex-start; }
        .glass-panel { background:rgba(255,255,255,0.7); backdrop-filter:blur(16px); -webkit-backdrop-filter:blur(16px); border:1px solid rgba(255,255,255,0.9); box-shadow:0 25px 50px -12px rgba(0,0,0,0.1); border-radius:16px; padding:32px; width:100%; max-width:800px; }
        .timeline-item { border-left: 3px solid #b8892f; padding-left: 20px; margin-bottom: 24px; position: relative; }
        .timeline-item::before { content: ''; position: absolute; left: -8px; top: 0; width: 13px; height: 13px; background: #b8892f; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 0 0 2px #b8892f; }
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

    <div style="position:relative; z-index:20; flex-shrink:0;">
        <?php $this->load->view('_sidebar', array('aktif' => 'surat')); ?>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('_topbar', array('judul' => 'Riwayat Revisi Surat')); ?>

        <main class="content-area">
            <div class="glass-panel">
                
                <div style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid rgba(0,0,0,0.1);">
                    <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f1712; margin-bottom: 4px;">
                        Log Revisi: <?= html_escape($surat_item['no_surat']) ?>
                    </h2>
                    <p style="color: #4b5563; font-size: 0.9rem;"><?= html_escape($surat_item['perihal']) ?></p>
                    <a href="<?= base_url('index.php/surat') ?>" style="display: inline-block; margin-top: 12px; color: #2563eb; font-size: 0.85rem; font-weight: 600; text-decoration: none;">&larr; Kembali ke Daftar Surat</a>
                </div>

                <?php if (!empty($riwayat)): ?>
                    <div style="margin-top: 24px;">
                        <?php foreach ($riwayat as $r): ?>
                            <div class="timeline-item">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                                    <span style="font-weight: 700; color: #b8892f; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">
                                        <!-- Tampilkan Nama Admin yang ngedit -->
                                        <?= html_escape($r['username'] ? $r['username'] : 'Admin') ?>
                                    </span>
                                    <span style="font-size: 0.8rem; color: #6b7280; font-weight: 600;"><?= date('d/m/Y H:i', strtotime($r['waktu'])) ?></span>
                                </div>
                                
                                <div style="background: rgba(0,0,0,0.03); padding: 12px; border-radius: 8px; font-size: 0.9rem; margin-bottom: 8px;">
                                    <strong>Alasan:</strong> <?= html_escape($r['alasan']) ?>
                                </div>
                                
                                <?php 
                                    $perubahan = json_decode($r['field_berubah'], true);
                                    if (!empty($perubahan)): 
                                ?>
                                    <p style="font-size: 0.75rem; font-weight: 700; color: #6b7280; margin: 12px 0 8px 0;">Detail Perubahan:</p>
                                    <ul style="margin: 0; padding-left: 20px; font-size: 0.85rem; color: #4b5563;">
                                        <?php foreach ($perubahan as $field => $val): ?>
                                            <li style="margin-bottom: 4px;">
                                                <strong><?= html_escape(ucfirst(str_replace('_', ' ', $field))) ?>:</strong><br>
                                                <span style="color: #dc2626; text-decoration: line-through; font-size: 0.8rem;"><?= html_escape($val['lama'] ? $val['lama'] : '(kosong)') ?></span>
                                                &rarr; 
                                                <span style="color: #059669; font-weight: 600;"><?= html_escape($val['baru'] ? $val['baru'] : '(kosong)') ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p style="font-size: 0.85rem; color: #6b7280; font-style: italic;">Tidak ada perubahan data (hanya upload file baru atau update internal).</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px 20px;">
                        <svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="#9ca3af" stroke-width="1.5" style="margin: 0 auto 16px auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <p style="color: #6b7280; font-size: 0.95rem;">Belum ada riwayat revisi untuk surat ini.</p>
                    </div>
                <?php endif; ?>

            </div>
        </main>
    </div>
</body>
</html>