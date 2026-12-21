<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Surat - E-Arsip Yonif 203</title>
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

        /* Tabel arsip: fixed layout, kolom proporsional, tanpa scroll horizontal */
        .tbl-arsip { width: 100%; border-collapse: collapse; font-size: 0.85rem; text-align: left; table-layout: fixed; }
        .tbl-arsip th { padding: 10px 12px; font-weight: 600; }
        .tbl-arsip td { padding: 10px 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; vertical-align: middle; }
        .tbl-arsip td.col-hal { white-space: normal; line-height: 1.45; }
        .tbl-arsip col.c-no    { width: 15%; }
        .tbl-arsip col.c-tgl   { width: 10%; }
        .tbl-arsip col.c-pihak { width: 16%; }
        .tbl-arsip col.c-hal   { width: auto; }
        .tbl-arsip col.c-st    { width: 11%; }
        .tbl-arsip col.c-aksi  { width: 8%; }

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
        <?php $this->load->view('_sidebar', array('aktif' => 'arsip')); ?>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('_topbar', array('judul' => 'Arsip Surat Terpusat')); ?>

        <main class="content-area custom-scrollbar">

            <div class="animate-enter" style="margin-bottom: 20px;">
                <p style="font-size: 0.85rem; color: #4b5563;">Pencarian terpadu atas seluruh surat masuk dan surat keluar (<?= $total ?> data).</p>
            </div>

            <!-- Pencarian & Filter -->
            <div class="glass-panel animate-enter delay-100" style="padding: 16px; margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 16px; align-items: center; justify-content: space-between;">
                <form action="<?= base_url('index.php/arsip') ?>" method="GET" style="display: flex; flex: 1; min-width: 280px;">
                    <input type="text" name="keyword" value="<?= isset($keyword) ? html_escape($keyword) : '' ?>"
                        placeholder="Cari no surat, pengirim/tujuan, atau perihal..."
                        class="input-tactical" style="border-radius: 8px 0 0 8px; border-right: none;">
                    <?php if (!empty($jenis)): ?><input type="hidden" name="jenis" value="<?= html_escape($jenis) ?>"><?php endif; ?>
                    <button type="submit" style="background: #2F3E2E; color: #fff; font-weight: 600; padding: 10px 20px; border-radius: 0 8px 8px 0; border: 1px solid #2F3E2E; border-left: none; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background='#1f2a1f'" onmouseout="this.style.background='#2F3E2E'">
                        Cari
                    </button>
                </form>
                <div style="display: flex; flex-wrap: wrap; gap: 8px; font-size: 0.85rem;">
                    <?php foreach (array('' => 'Semua', 'masuk' => 'Surat Masuk', 'keluar' => 'Surat Keluar') as $k => $lbl): ?>
                        <a href="<?= base_url('index.php/arsip' . ($k ? '?jenis=' . $k : '') . (!empty($keyword) ? (($k ? '&' : '?') . 'keyword=' . urlencode($keyword)) : '')) ?>"
                            style="padding: 6px 14px; border-radius: 9999px; font-weight: 600; text-decoration: none; transition: 0.3s;
                            <?= ($jenis === $k) ? 'background: #b8892f; color: #fff; border: 1px solid #b8892f;' : 'background: rgba(255,255,255,0.6); color: #4b5563; border: 1px solid rgba(0,0,0,0.1);' ?>"
                            onmouseover="this.style.background='<?= ($jenis === $k) ? '#a17626' : 'rgba(255,255,255,0.9)' ?>'"
                            onmouseout="this.style.background='<?= ($jenis === $k) ? '#b8892f' : 'rgba(255,255,255,0.6)' ?>'">
                            <?= $lbl ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Surat Masuk -->
            <?php if ($jenis !== 'keluar'): ?>
                <div class="animate-enter delay-100" style="margin-bottom: 32px;">
                    <h3 class="text-gold" style="font-size: 1.1rem; margin-bottom: 12px;">Surat Masuk (<?= (int) $jumlah_masuk ?>)</h3>
                    <div class="glass-panel" style="padding: 0; overflow: hidden;">
                        <table class="tbl-arsip">
                            <colgroup>
                                <col class="c-no"><col class="c-tgl"><col class="c-pihak"><col class="c-hal"><col class="c-st"><col class="c-aksi">
                            </colgroup>
                            <thead style="background: rgba(255, 255, 255, 0.5); color: #0f1712; border-bottom: 1px solid rgba(0,0,0,0.1);">
                                <tr>
                                    <th>No. Surat</th>
                                    <th>Tanggal</th>
                                    <th>Pengirim</th>
                                    <th>Perihal</th>
                                    <th style="text-align: center;">Status</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody style="color: #4b5563;">
                                <?php if (!empty($masuk)): foreach ($masuk as $m):
                                    $st = $m['status'];
                                    if ($st === 'Baru') { $badge = 'background: rgba(59,130,246,0.15); color: #2563eb; border: 1px solid rgba(59,130,246,0.3);'; }
                                    elseif ($st === 'Didisposisi') { $badge = 'background: rgba(168,85,247,0.15); color: #7c3aed; border: 1px solid rgba(168,85,247,0.3);'; }
                                    elseif ($st === 'Diproses') { $badge = 'background: rgba(234,179,8,0.15); color: #ca8a04; border: 1px solid rgba(234,179,8,0.3);'; }
                                    else { $badge = 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);'; }
                                ?>
                                    <tr style="border-bottom: 1px solid rgba(0,0,0,0.05); transition: 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.4)'" onmouseout="this.style.background='transparent'">
                                        <td style="font-weight: 600; color: #0f1712;" title="<?= html_escape($m['no_surat']) ?>"><?= html_escape($m['no_surat']) ?></td>
                                        <td><?= !empty($m['tanggal_surat']) ? date('d/m/Y', strtotime($m['tanggal_surat'])) : date('d/m/Y', strtotime($m['tanggal_terima'])) ?></td>
                                        <td title="<?= html_escape($m['pengirim']) ?>"><?= html_escape($m['pengirim']) ?></td>
                                        <td class="col-hal" title="<?= html_escape($m['perihal']) ?>"><?= html_escape($m['perihal']) ?></td>
                                        <td style="text-align: center;"><span style="font-size: 0.75rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; <?= $badge ?>"><?= html_escape($st) ?></span></td>
                                        <td style="text-align: center;">
                                            <a href="<?= base_url('index.php/arsip/detail/masuk/' . $m['id_surat']) ?>" style="color: #2563eb; font-weight: 600; text-decoration: underline; font-size: 0.8rem;" onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#2563eb'">Detail</a>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="6" style="padding: 24px; text-align: center; color: #6b7280; white-space: normal;">Tidak ada surat masuk.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top: 12px; color: #4b5563;">
                        <?= isset($pagination_masuk) ? $pagination_masuk : '' ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Surat Keluar -->
            <?php if ($jenis !== 'masuk'): ?>
                <div class="animate-enter delay-200">
                    <h3 class="text-gold" style="font-size: 1.1rem; margin-bottom: 12px;">Surat Keluar (<?= (int) $jumlah_keluar ?>)</h3>
                    <div class="glass-panel" style="padding: 0; overflow: hidden;">
                        <table class="tbl-arsip">
                            <colgroup>
                                <col class="c-no"><col class="c-tgl"><col class="c-pihak"><col class="c-hal"><col class="c-st"><col class="c-aksi">
                            </colgroup>
                            <thead style="background: rgba(255, 255, 255, 0.5); color: #0f1712; border-bottom: 1px solid rgba(0,0,0,0.1);">
                                <tr>
                                    <th>No. Surat</th>
                                    <th>Tanggal</th>
                                    <th>Tujuan</th>
                                    <th>Perihal</th>
                                    <th style="text-align: center;">Status</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody style="color: #4b5563;">
                                <?php if (!empty($keluar)): foreach ($keluar as $k):
                                    $st = $k['status'];
                                    if ($st === 'Draft') { $badge = 'background: rgba(234,179,8,0.15); color: #ca8a04; border: 1px solid rgba(234,179,8,0.3);'; }
                                    else { $badge = 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);'; }
                                ?>
                                    <tr style="border-bottom: 1px solid rgba(0,0,0,0.05); transition: 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.4)'" onmouseout="this.style.background='transparent'">
                                        <td style="font-weight: 600; color: #0f1712;" title="<?= html_escape($k['no_surat']) ?>"><?= html_escape($k['no_surat']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($k['tanggal_keluar'])) ?></td>
                                        <td title="<?= html_escape($k['tujuan']) ?>"><?= html_escape($k['tujuan']) ?></td>
                                        <td class="col-hal" title="<?= html_escape($k['perihal']) ?>"><?= html_escape($k['perihal']) ?></td>
                                        <td style="text-align: center;"><span style="font-size: 0.75rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; <?= $badge ?>"><?= html_escape($st) ?></span></td>
                                        <td style="text-align: center;">
                                            <a href="<?= base_url('index.php/arsip/detail/keluar/' . $k['id_surat_keluar']) ?>" style="color: #2563eb; font-weight: 600; text-decoration: underline; font-size: 0.8rem;" onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#2563eb'">Detail</a>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="6" style="padding: 24px; text-align: center; color: #6b7280; white-space: normal;">Tidak ada surat keluar.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top: 12px; color: #4b5563;">
                        <?= isset($pagination_keluar) ? $pagination_keluar : '' ?>
                    </div>
                </div>
            <?php endif; ?>

        </main>
    </div>

</body>
</html>