<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - E-Arsip Yonif 203</title>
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
            padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; transition: 0.3s;
            text-transform: uppercase; letter-spacing: 1px; font-size: 0.8rem;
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
        <?php $this->load->view('_sidebar', array('aktif' => 'notifikasi')); ?>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('_topbar', array('judul' => 'Notifikasi')); ?>

        <main class="content-area custom-scrollbar">
            
            <!-- Header & Tombol Aksi -->
            <div class="animate-enter" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
                <div>
                    <?php if ($belum_dibaca > 0): ?>
                        <p style="font-size: 0.9rem; color: #b8892f; font-weight: 600;">
                            <span style="display: inline-block; width: 8px; height: 8px; background: #dc2626; border-radius: 50%; margin-right: 8px; animation: pulse 2s infinite;"></span>
                            <?= $belum_dibaca ?> notifikasi belum dibaca
                        </p>
                    <?php else: ?>
                        <p style="font-size: 0.9rem; color: #4b5563; font-weight: 600;">Semua notifikasi sudah dibaca.</p>
                    <?php endif; ?>
                </div>
                <?php if ($belum_dibaca > 0): ?>
                    <form action="<?= base_url('index.php/notifikasi/tandai_semua') ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-gold">
                            Tandai Semua Dibaca
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Flashdata -->
            <div class="animate-enter">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 mb-6 rounded-r-lg"><?= html_escape($this->session->flashdata('success')) ?></div>
                <?php endif; ?>
            </div>

            <!-- Daftar Notifikasi -->
            <div class="animate-enter delay-100" style="max-width: 800px;">
                <?php
                $bulan_id = array(
                    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                );
                if (!empty($daftar)):
                ?>
                    <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 12px;">
                        <?php foreach ($daftar as $n):
                            $ts_notif = strtotime($n['waktu']);
                            $waktu_tampil = $ts_notif
                                ? (date('d', $ts_notif) . ' ' . $bulan_id[(int) date('n', $ts_notif)] . ' ' . date('Y, H:i', $ts_notif) . ' WIB')
                                : html_escape($n['waktu']);
                        ?>
                            <li class="glass-panel" style="padding: 16px 20px; border-left: 4px solid <?= $n['dibaca'] ? 'rgba(0,0,0,0.1)' : '#b8892f' ?>; <?= $n['dibaca'] ? 'opacity: 0.7;' : '' ?> transition: 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.85)'" onmouseout="this.style.background='rgba(255,255,255,0.6)'">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
                                    <div style="display: flex; gap: 12px; align-items: flex-start; flex: 1; min-width: 220px;">
                                        <!-- Ikon Lonceng/Bintang -->
                                        <div style="margin-top: 2px;">
                                            <?php if (!$n['dibaca']): ?>
                                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#b8892f" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                                            <?php else: ?>
                                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#9ca3af" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div>
                                            <p style="font-size: 0.9rem; color: <?= $n['dibaca'] ? '#6b7280' : '#0f1712' ?>; font-weight: <?= $n['dibaca'] ? '400' : '600' ?>; margin: 0 0 6px 0; line-height: 1.4;">
                                                <?= html_escape($n['pesan']) ?>
                                            </p>
                                            
                                            <?php if (!empty($n['tautan'])): ?>
                                                <a href="<?= base_url('index.php/notifikasi/baca/' . $n['id_notifikasi']) ?>"
                                                    style="font-size: 0.8rem; color: #2563eb; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: 0.2s;"
                                                    onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#2563eb'">
                                                    Lihat Detail &rarr;
                                                </a>
                                            <?php elseif (!$n['dibaca']): ?>
                                                <a href="<?= base_url('index.php/notifikasi/baca/' . $n['id_notifikasi']) ?>"
                                                    style="font-size: 0.8rem; color: #4b5563; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: 0.2s;"
                                                    onmouseover="this.style.color='#0f1712'" onmouseout="this.style.color='#4b5563'">
                                                    Tandai sudah dibaca &rarr;
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <span class="font-mono-code" style="font-size: 0.75rem; color: #6b7280; white-space: nowrap; flex-shrink: 0;">
                                        <?= $waktu_tampil ?>
                                    </span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="glass-panel" style="padding: 40px; text-align: center; color: #6b7280;">
                        <svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="#9ca3af" stroke-width="1.5" style="margin: 0 auto 16px auto; display: block;"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                        <p style="font-size: 0.95rem;">Belum ada notifikasi.</p>
                    </div>
                <?php endif; ?>
            </div>

        </main>
    </div>

</body>
</html>