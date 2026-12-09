<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Revisi - E-Arsip Yonif 203</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.1"></script>
    <style>
        body { margin:0; padding:0; font-family:'Inter',sans-serif; background:#d3d1c1; color:#1f2937; display:flex; min-height:100vh; overflow-x:hidden; }
        .bg-cover-img { position:fixed; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:-1; }
        .main-wrapper { flex:1; display:flex; flex-direction:column; position:relative; z-index:10; min-width:0; }
        .content-area { padding:24px; flex:1; overflow-y:auto; display:flex; justify-content:center; align-items:flex-start; }
        .glass-panel { background:rgba(255,255,255,0.7); backdrop-filter:blur(16px); -webkit-backdrop-filter:blur(16px); border:1px solid rgba(255,255,255,0.9); box-shadow:0 25px 50px -12px rgba(0,0,0,0.1); border-radius:16px; padding:40px; width:100%; max-width:600px; }
        .input-tactical { width:100%; background:rgba(255,255,255,0.8); border:1px solid rgba(0,0,0,0.1); border-radius:8px; padding:12px 16px; color:#1f2937; font-size:0.95rem; outline:none; transition:0.3s; }
        .input-tactical:focus { border-color:#b8892f; box-shadow:0 0 15px rgba(184,137,47,0.2); background:#fff; }
        .btn-gold { background:linear-gradient(90deg,#b8892f,#d4af37); color:#fff; font-weight:800; padding:12px 24px; border-radius:8px; border:none; cursor:pointer; transition:0.3s; text-transform:uppercase; letter-spacing:1px; font-size:0.85rem; }
        .btn-gold:hover { transform:translateY(-2px); box-shadow:0 10px 20px rgba(184,137,47,0.3); }
        @keyframes fadeUp { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }
        .animate-enter { animation:fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) forwards; }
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
        <?php $this->load->view('_topbar', array('judul' => 'Konfirmasi Revisi Surat')); ?>

        <main class="content-area">
            <div class="glass-panel animate-enter" style="border-top:4px solid #ca8a04;">

                <div style="display:flex; justify-content:center; margin-bottom:16px;">
                    <div style="width:64px; height:64px; background:rgba(234,179,8,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; border:1px solid rgba(234,179,8,0.4);">
                        <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="#ca8a04" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-3l-6.92-12a2 2 0 00-3.48 0l-6.92 12a2 2 0 001.74 3z" />
                        </svg>
                    </div>
                </div>

                <h2 style="font-size:1.25rem; font-weight:700; color:#0f1712; text-align:center; margin-bottom:8px;">⚠ Perhatian</h2>
                <p style="font-size:0.9rem; color:#4b5563; text-align:center; line-height:1.7; margin-bottom:8px;">
                    Surat ini berstatus <strong>SELESAI</strong>. Perubahan yang Anda lakukan akan
                    <strong>TERCATAT</strong> di log revisi (siapa, kapan, alasan, dan apa yang diubah).
                </p>
                <p style="font-size:0.8rem; color:#6b7280; text-align:center; margin-bottom:24px;">
                    No. Surat: <strong><?= html_escape($surat_item['no_surat']) ?></strong> — <?= html_escape($surat_item['perihal']) ?>
                </p>

                <form action="<?= base_url('index.php/surat/edit_lanjut/' . $surat_item['id_surat']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <div style="margin-bottom:20px;">
                        <label style="display:block; font-size:0.75rem; font-weight:700; color:#4b5563; margin-bottom:8px; text-transform:uppercase; letter-spacing:1px;">
                            Alasan Revisi <span style="color:#dc2626;">*wajib</span>
                        </label>
                        <textarea name="alasan_revisi" rows="3" required class="input-tactical"
                            placeholder="Contoh: koreksi typo perihal, ganti file scan yang salah upload..."></textarea>
                    </div>
                    <div style="display:flex; gap:12px; justify-content:flex-end;">
                        <a href="<?= base_url('index.php/surat') ?>"
                           style="padding:12px 24px; border-radius:8px; background:#e5e7eb; color:#4b5563; text-decoration:none; font-weight:700; font-size:0.85rem; text-transform:uppercase; letter-spacing:1px;">
                            Batal
                        </a>
                        <button type="submit" class="btn-gold">Lanjut Edit</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>