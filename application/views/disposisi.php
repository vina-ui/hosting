<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disposisi Digital - E-Arsip Yonif 203</title>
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
        .delay-200 { animation-delay: 200ms; opacity: 0; }

        .input-tactical {
            width: 100%; background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(0,0,0,0.1);
            border-radius: 8px; padding: 10px 14px; color: #1f2937; font-size: 0.9rem; outline: none; transition: 0.3s;
        }
        .input-tactical:focus { border-color: #b8892f; box-shadow: 0 0 15px rgba(184,137,47,0.2); background: #fff; }
        .input-tactical::placeholder { color: #9ca3af; }
        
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
        <?php $this->load->view('_topbar', array('judul' => 'Disposisi Digital')); ?>

        <main class="content-area custom-scrollbar">

            <!-- Flashdata -->
            <div class="animate-enter">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 mb-6 rounded-r-lg"><?= html_escape($this->session->flashdata('success')) ?></div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg"><?= html_escape($this->session->flashdata('error')) ?></div>
                <?php endif; ?>
            </div>

            <!-- Tombol Aksi -->
            <div class="animate-enter delay-100" style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <?php if (user_can('disposisi', 'create')): ?>
                    <a href="<?= base_url('index.php/disposisi/tambah') ?>" class="btn-gold" style="display: inline-flex; align-items: center; gap: 8px;">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Buat Disposisi Baru
                    </a>
                <?php else: ?>
                    <div></div>
                <?php endif; ?>

                <form action="<?= base_url('index.php/disposisi') ?>" method="GET" style="display: flex; min-width: 300px; flex: 1; max-width: 500px;">
                    <input type="text" name="keyword" value="<?= isset($keyword) ? html_escape($keyword) : '' ?>"
                        placeholder="Cari no surat, instruksi, atau staf..."
                        class="input-tactical" style="border-radius: 8px 0 0 8px; border-right: none;">
                    <button type="submit" style="background: #2F3E2E; color: #fff; font-weight: 600; padding: 10px 20px; border-radius: 0; border: 1px solid #2F3E2E; border-left: none; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background='#1f2a1f'" onmouseout="this.style.background='#2F3E2E'">
                        Cari
                    </button>
                    <?php if (!empty($keyword)): ?>
                        <a href="<?= base_url('index.php/disposisi') ?>" style="background: rgba(220,38,38,0.1); color: #dc2626; font-weight: 600; padding: 10px 16px; border-radius: 0 8px 8px 0; border: 1px solid rgba(220,38,38,0.3); border-left: none; text-decoration: none; display: flex; align-items: center; transition: 0.3s;" onmouseover="this.style.background='rgba(220,38,38,0.2)'" onmouseout="this.style.background='rgba(220,38,38,0.1)'">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Tabel Data -->
            <div class="glass-panel animate-enter delay-200" style="padding: 0; overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; text-align: left; white-space: nowrap;">
                        <thead style="background: rgba(255, 255, 255, 0.5); color: #0f1712; border-bottom: 1px solid rgba(0,0,0,0.1);">
                            <tr>
                                <th style="padding: 14px 18px; font-weight: 600;">No</th>
                                <th style="padding: 14px 18px; font-weight: 600;">No. Surat</th>
                                <th style="padding: 14px 18px; font-weight: 600;">Instruksi</th>
                                <th style="padding: 14px 18px; font-weight: 600;">Penanggung Jawab</th>
                                <th style="padding: 14px 18px; font-weight: 600; text-align: center;">Tenggat</th>
                                <th style="padding: 14px 18px; font-weight: 600; text-align: center;">Status</th>
                                <th style="padding: 14px 18px; font-weight: 600; text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody style="color: #4b5563;">
                            <?php $no = 1; if (!empty($disposisi)): foreach ($disposisi as $d):
                                $st = $d['status'];
                                if ($st === 'Menunggu') { $badge = 'background: rgba(234,179,8,0.15); color: #ca8a04; border: 1px solid rgba(234,179,8,0.3);'; }
                                elseif ($st === 'Diproses') { $badge = 'background: rgba(37,99,235,0.15); color: #2563eb; border: 1px solid rgba(37,99,235,0.3);'; }
                                else { $badge = 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);'; }
                                $terlambat = (!empty($d['tenggat']) && $d['status'] !== 'Selesai' && $d['tenggat'] < date('Y-m-d'));
                            ?>
                                <tr style="border-bottom: 1px solid rgba(0,0,0,0.05); transition: 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.4)'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 14px 18px; color: #6b7280;"><?= $no++ ?></td>
                                    <td style="padding: 14px 18px; font-weight: 600; color: #0f1712;"><?= html_escape($d['no_surat']) ?></td>
                                    <td style="padding: 14px 18px; max-width: 200px; overflow: hidden; text-overflow: ellipsis;" title="<?= html_escape($d['instruksi']) ?>"><?= html_escape($d['instruksi']) ?></td>
                                    <td style="padding: 14px 18px;"><?= html_escape($d['nama_penanggung']) ?></td>
                                    <td style="padding: 14px 18px; text-align: center;">
                                        <?php if (!empty($d['tenggat'])): ?>
                                            <span style="font-weight: 600; <?= $terlambat ? 'color: #dc2626;' : 'color: #4b5563;' ?>">
                                                <?= date('d/m/Y', strtotime($d['tenggat'])) ?>
                                                <?php if ($terlambat): ?><br><span style="font-size: 0.65rem; background: rgba(220,38,38,0.1); padding: 2px 6px; border-radius: 4px; color: #dc2626; border: 1px solid rgba(220,38,38,0.2);">Terlambat</span><?php endif; ?>
                                            </span>
                                        <?php else: ?>
                                            <span style="color: #9ca3af;">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 14px 18px; text-align: center;"><span style="font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 4px; <?= $badge ?>"><?= html_escape($st) ?></span></td>
                                    <td style="padding: 14px 18px; text-align: center;">
                                        <a href="<?= base_url('index.php/disposisi/detail/' . $d['id_disposisi']) ?>" style="color: #2563eb; font-weight: 600; text-decoration: underline; font-size: 0.8rem;" onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#2563eb'">Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="7" style="padding: 24px; text-align: center; color: #6b7280;">Belum ada disposisi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="margin-top: 20px; color: #4b5563;">
                <?= isset($pagination) ? $pagination : '' ?>
            </div>

        </main>
    </div>

</body>
</html>