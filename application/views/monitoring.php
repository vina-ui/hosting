<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Tindak Lanjut - E-Arsip Yonif 203</title>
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
        
        select.input-tactical { appearance: none; background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23b8892f%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E"); background-repeat: no-repeat; background-position: right 0.5rem top 50%; background-size: 0.65rem auto; }

        .btn-gold {
            background: linear-gradient(90deg, #b8892f, #d4af37); color: #fff; font-weight: 800;
            padding: 8px 16px; border-radius: 6px; border: none; cursor: pointer; transition: 0.3s;
            text-transform: uppercase; letter-spacing: 1px; font-size: 0.75rem;
        }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(184,137,47,0.3); }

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
        <?php $this->load->view('_sidebar', array('aktif' => 'monitoring')); ?>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('_topbar', array('judul' => 'Monitoring Tindak Lanjut')); ?>

        <main class="content-area custom-scrollbar">

            <div class="animate-enter" style="margin-bottom: 16px;">
                <p style="font-size: 0.85rem; color: #4b5563;">Pantau perkembangan pelaksanaan arahan pimpinan dari disposisi.</p>
            </div>

            <!-- Flashdata -->
            <div class="animate-enter">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 mb-6 rounded-r-lg"><?= html_escape($this->session->flashdata('success')) ?></div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg"><?= html_escape($this->session->flashdata('error')) ?></div>
                <?php endif; ?>
            </div>

            <!-- Ringkasan -->
            <div class="animate-enter delay-100" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
                <!-- Total -->
                <div class="glass-panel" style="padding: 16px; text-align: center; border-top: 3px solid #6b7280;">
                    <p class="font-mono-code" style="font-size: 1.75rem; font-weight: bold; color: #0f1712;"><?= $ringkasan['total'] ?></p>
                    <p style="font-size: 0.75rem; color: #4b5563; font-weight: 600;">Total Tugas</p>
                </div>
                <!-- Menunggu -->
                <div class="glass-panel" style="padding: 16px; text-align: center; border-top: 3px solid #eab308;">
                    <p class="font-mono-code" style="font-size: 1.75rem; font-weight: bold; color: #ca8a04;"><?= $ringkasan['menunggu'] ?></p>
                    <p style="font-size: 0.75rem; color: #4b5563; font-weight: 600;">Menunggu</p>
                </div>
                <!-- Selesai -->
                <div class="glass-panel" style="padding: 16px; text-align: center; border-top: 3px solid #059669;">
                    <p class="font-mono-code" style="font-size: 1.75rem; font-weight: bold; color: #059669;"><?= $ringkasan['selesai'] ?></p>
                    <p style="font-size: 0.75rem; color: #4b5563; font-weight: 600;">Selesai</p>
                </div>
                <!-- Terlambat -->
                <div class="glass-panel" style="padding: 16px; text-align: center; border-top: 3px solid #dc2626;">
                    <p class="font-mono-code" style="font-size: 1.75rem; font-weight: bold; color: #dc2626;"><?= $ringkasan['terlambat'] ?></p>
                    <p style="font-size: 0.75rem; color: #4b5563; font-weight: 600;">Terlambat</p>
                </div>
            </div>

            <!-- Pencarian + Filter -->
            <div class="glass-panel animate-enter delay-100" style="padding: 16px; margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 16px; align-items: center; justify-content: space-between;">
                <form action="<?= base_url('index.php/monitoring') ?>" method="GET" style="display: flex; flex: 1; min-width: 250px;">
                    <input type="text" name="keyword" value="<?= isset($keyword) ? html_escape($keyword) : '' ?>" placeholder="Cari no surat / instruksi..."
                        class="input-tactical" style="border-radius: 8px 0 0 8px; border-right: none;">
                    <?php if (!empty($filter)): ?><input type="hidden" name="filter" value="<?= html_escape($filter) ?>"><?php endif; ?>
                    <button type="submit" style="background: #2F3E2E; color: #fff; font-weight: 600; padding: 10px 20px; border-radius: 0 8px 8px 0; border: 1px solid #2F3E2E; border-left: none; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background='#1f2a1f'" onmouseout="this.style.background='#2F3E2E'">
                        Cari
                    </button>
                </form>
                <div style="display: flex; flex-wrap: wrap; gap: 8px; font-size: 0.85rem;">
                    <?php foreach (array('' => 'Semua', 'menunggu' => 'Menunggu', 'selesai' => 'Selesai', 'terlambat' => 'Terlambat') as $k => $lbl): ?>
                        <a href="<?= base_url('index.php/monitoring' . ($k ? '?filter=' . $k : '') . (!empty($keyword) ? (($k ? '&' : '?') . 'keyword=' . urlencode($keyword)) : '')) ?>"
                            style="padding: 6px 14px; border-radius: 9999px; font-weight: 600; text-decoration: none; transition: 0.3s; 
                            <?= ($filter === $k) ? 'background: #b8892f; color: #fff; border: 1px solid #b8892f;' : 'background: rgba(255,255,255,0.6); color: #4b5563; border: 1px solid rgba(0,0,0,0.1);' ?>"
                            onmouseover="this.style.background='<?= ($filter === $k) ? '#a17626' : 'rgba(255,255,255,0.9)' ?>'" 
                            onmouseout="this.style.background='<?= ($filter === $k) ? '#b8892f' : 'rgba(255,255,255,0.6)' ?>'">
                            <?= $lbl ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Tabel Data -->
            <div class="glass-panel animate-enter delay-200" style="padding: 0; overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; text-align: left; white-space: nowrap;">
                        <thead style="background: rgba(255, 255, 255, 0.5); color: #0f1712; border-bottom: 1px solid rgba(0,0,0,0.1);">
                            <tr>
                                <th style="padding: 14px 18px; font-weight: 600;">No. Surat</th>
                                <th style="padding: 14px 18px; font-weight: 600;">Instruksi</th>
                                <th style="padding: 14px 18px; font-weight: 600;">Penanggung Jawab</th>
                                <th style="padding: 14px 18px; font-weight: 600; text-align: center;">Tenggat</th>
                                <th style="padding: 14px 18px; font-weight: 600; text-align: center;">Status</th>
                                <th style="padding: 14px 18px; font-weight: 600; text-align: center;">Perbarui Status</th>
                                <th style="padding: 14px 18px; font-weight: 600;">Hasil / Catatan</th>
                            </tr>
                        </thead>
                        <tbody style="color: #4b5563;">
                            <?php if (!empty($monitoring)): foreach ($monitoring as $m):
                                $st = $m['status'];
                                if ($st === 'Menunggu') { $badge = 'background: rgba(234,179,8,0.15); color: #ca8a04; border: 1px solid rgba(234,179,8,0.3);'; }
                                elseif ($st === 'Diproses') { $badge = 'background: rgba(37,99,235,0.15); color: #2563eb; border: 1px solid rgba(37,99,235,0.3);'; }
                                else { $badge = 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);'; }
                                
                                $terlambat = (!empty($m['tenggat']) && $st !== 'Selesai' && $m['tenggat'] < date('Y-m-d'));
                                $boleh_ubah = user_can('monitoring', 'update_status') && (current_role() !== 'Staf' || (int) $m['id_user'] === (int) current_user_id());
                            ?>
                                <tr style="border-bottom: 1px solid rgba(0,0,0,0.05); transition: 0.2s; vertical-align: top;" onmouseover="this.style.background='rgba(255,255,255,0.4)'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 14px 18px; font-weight: 600; color: #0f1712;">
                                        <?= html_escape($m['no_surat']) ?>
                                        <a href="<?= base_url('index.php/disposisi/detail/' . $m['id_disposisi']) ?>" style="display: block; font-size: 0.75rem; color: #2563eb; text-decoration: underline; margin-top: 4px;">Detail</a>
                                    </td>
                                    <td style="padding: 14px 18px; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: normal;" title="<?= html_escape($m['instruksi']) ?>"><?= html_escape($m['instruksi']) ?></td>
                                    <td style="padding: 14px 18px;"><?= html_escape($m['nama_penanggung']) ?></td>
                                    
                                    <td style="padding: 14px 18px; text-align: center; <?= $terlambat ? 'color: #dc2626; font-weight: bold;' : '' ?>">
                                        <?= !empty($m['tenggat']) ? date('d/m/Y', strtotime($m['tenggat'])) : '—' ?>
                                        <?php if ($terlambat): ?><br><span style="font-size: 0.65rem; background: rgba(220,38,38,0.1); padding: 2px 6px; border-radius: 4px; color: #dc2626; border: 1px solid rgba(220,38,38,0.2);">Terlambat</span><?php endif; ?>
                                    </td>
                                    
                                    <td style="padding: 14px 18px; text-align: center;">
                                        <span style="font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 4px; <?= $badge ?>"><?= html_escape($st) ?></span>
                                    </td>
                                    
                                    <td style="padding: 14px 18px;">
                                        <?php if ($boleh_ubah): ?>
                                            <form action="<?= base_url('index.php/monitoring/update_status/' . $m['id_disposisi']) ?>" method="POST" style="display: flex; flex-direction: column; gap: 6px;">
                                                <?= csrf_field() ?>
                                                <select name="status" class="input-tactical" style="padding: 6px 24px 6px 10px; font-size: 0.75rem;">
                                                    <?php foreach (array('Menunggu', 'Selesai') as $s): ?>
                                                        <option value="<?= $s ?>" <?= ($s === $st) ? 'selected' : '' ?>><?= $s ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="btn-gold" style="padding: 6px 10px; font-size: 0.7rem;">Simpan</button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: #9ca3af; font-size: 0.8rem; display: block; text-align: center;">—</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td style="padding: 14px 18px; min-width: 250px; white-space: normal;">
                                        <?php if ($boleh_ubah || user_can('monitoring', 'update_hasil')): ?>
                                            <form action="<?= base_url('index.php/monitoring/update_hasil/' . $m['id_disposisi']) ?>" method="POST" style="display: flex; flex-direction: column; gap: 6px;">
                                                <?= csrf_field() ?>
                                                <textarea name="hasil" rows="2" class="input-tactical" style="font-size: 0.8rem; padding: 8px;" placeholder="Catatan perkembangan..."><?= html_escape($m['hasil']) ?></textarea>
                                                <button type="submit" style="align-self: flex-start; background: #4b5563; color: #fff; font-size: 0.7rem; padding: 6px 10px; border-radius: 6px; border: none; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background='#374151'" onmouseout="this.style.background='#4b5563'">Simpan Catatan</button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: #4b5563; font-size: 0.8rem;"><?= $m['hasil'] ? html_escape($m['hasil']) : '—' ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="7" style="padding: 24px; text-align: center; color: #6b7280;">Belum ada tugas tindak lanjut.</td></tr>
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