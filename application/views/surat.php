<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Masuk - E-Arsip Yonif 203</title>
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

        select.input-tactical { appearance: none; background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23b8892f%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E"); background-repeat: no-repeat; background-position: right 1rem top 50%; background-size: 0.65rem auto; }

        .btn-gold {
            background: linear-gradient(90deg, #b8892f, #d4af37); color: #fff; font-weight: 800;
            padding: 10px 24px; border-radius: 8px; border: none; cursor: pointer; transition: 0.3s;
            text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;
        }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(184,137,47,0.3); }

        .btn-ai { background: rgba(126, 34, 206, 0.1); border: 1px solid rgba(126, 34, 206, 0.3); color: #7e22ce; transition: 0.3s; }
        .btn-ai:hover { background: rgba(126, 34, 206, 0.2); box-shadow: 0 0 15px rgba(126, 34, 206, 0.2); }
    /* Perbaikan tampilan tabel surat masuk */
    /* Perbaikan tampilan tabel surat masuk */
    .table-responsive th,
    .table-responsive td {
        padding: 10px 8px;
        vertical-align: middle;
        white-space: normal;
        overflow-wrap: break-word;
        word-break: normal;
    }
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
            /* Biar tabel tetap rapi dengan colgroup dan bisa digeser di HP lewat wrapper overflow-x */
            table.table-responsive {
                display: table !important;
                white-space: normal !important;
            }
        }
    </style>
</head>
<body>

    <img src="<?= base_url('assets/img/bg-tni-v4.png') ?>" alt="Background TNI" class="bg-cover-img">

    <div style="position: relative; z-index: 20; flex-shrink: 0;">
        <?php $this->load->view('_sidebar', array('aktif' => 'surat')); ?>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('_topbar', array('judul' => 'Arsip Surat Masuk')); ?>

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

            <!-- Form Input Surat -->
            <?php if (user_can('surat_masuk', 'create')): ?>
                <div class="glass-panel animate-enter delay-100" style="margin-bottom: 24px; border-top: 3px solid #b8892f; padding: 24px;">
                    <h3 class="text-lg font-bold text-[#0f1712] mb-4" style="display: flex; align-items: center; gap: 8px;">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#b8892f" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        Arsipkan Surat Baru
                    </h3>

                    <form action="<?= base_url('index.php/surat/tambah') ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <!-- BAGIAN 1: UNGGAH SCAN -->
                        <div style="margin-bottom: 24px; padding: 20px; border: 1px dashed rgba(184,137,47,0.4); border-radius: 8px; background: rgba(255,255,255,0.5);">
                            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #4b5563; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">1. Unggah Scan / Foto Surat</label>
                            <input type="file" name="file_scan" id="file_scan" accept=".jpg,.jpeg,.png,.pdf"
                                class="input-tactical" required>
                            <p style="font-size: 0.7rem; color: #6b7280; margin-top: 6px;">Foto (JPG/PNG) atau PDF bisa dibaca AI. Maks 10MB.</p>

                            <div id="wrap-preview" class="hidden" style="margin-top: 16px; text-align: center;">
                                <img id="preview-gambar" src="" alt="Pratinjau scan" style="display: inline-block; max-height: 250px; border-radius: 8px; border: 1px solid rgba(184,137,47,0.3);">
                            </div>

                            <div style="margin-top: 16px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <button type="button" id="btn-ai" class="btn-ai" style="padding: 8px 16px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; cursor: pointer;">
                                    ✨ Baca Otomatis dengan AI
                                </button>
                                <button type="button" id="btn-ulang" class="hidden" style="background: #e5e7eb; border: 1px solid #d1d5db; color: #4b5563; padding: 8px 16px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: 0.3s;">
                                    🔄 Baca Ulang
                                </button>
                                <span id="status-ai" style="font-size: 0.8rem; color: #4b5563;"></span>
                            </div>
                        </div>

                        <!-- BAGIAN 2: KOLOM FORM -->
                        <p style="font-size: 0.75rem; font-weight: 700; color: #b8892f; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 1px;">2. Periksa & Lengkapi Kolom</p>

                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 16px;">
                            <div>
                                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #4b5563; margin-bottom: 6px;">Nomor Surat</label>
                                <input type="text" name="no_surat" id="f_no_surat" class="input-tactical" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #4b5563; margin-bottom: 6px;">Tanggal Surat</label>
                                <input type="date" name="tanggal_surat" id="f_tanggal_surat" class="input-tactical" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #4b5563; margin-bottom: 6px;">Tanggal Terima</label>
                                <input type="date" name="tanggal_terima" class="input-tactical" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #4b5563; margin-bottom: 6px;">Pengirim</label>
                                <input type="text" name="pengirim" id="f_pengirim" class="input-tactical" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #4b5563; margin-bottom: 6px;">Kategori Surat</label>
                                <select name="id_kategori" class="input-tactical" required>
                                    <option value="">Pilih Kategori...</option>
                                    <?php foreach ($kategori as $k): ?>
                                        <option value="<?= (int) $k['id_kategori'] ?>"><?= html_escape($k['nama_kategori']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #4b5563; margin-bottom: 6px;">Perihal</label>
                            <textarea name="perihal" id="f_perihal" rows="2" class="input-tactical" required></textarea>
                        </div>

                        <div style="margin-bottom: 24px;">
                            <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #4b5563; margin-bottom: 6px;">Ringkasan (opsional)</label>
                            <textarea name="ringkasan" id="f_ringkasan" rows="2" class="input-tactical"></textarea>
                        </div>

                        <button type="submit" class="btn-gold" style="width: 100%; max-width: 250px;">
                            Simpan Arsip
                        </button>
                    </form>
                </div>
            <?php endif; ?>

            <!-- Filter & Pencarian -->
            <div class="glass-panel animate-enter delay-100" style="padding: 16px; margin-bottom: 24px;">
                <form action="<?= base_url('index.php/surat') ?>" method="GET" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
                    <div style="display: flex; flex: 1; min-width: 220px;">
                        <input type="text" name="keyword" value="<?= isset($keyword) ? html_escape($keyword) : '' ?>"
                            placeholder="Cari no surat, pengirim, atau perihal..."
                            class="input-tactical" style="border-radius: 8px 0 0 8px; border-right: none;">
                        <button type="submit" style="background: #2F3E2E; color: #fff; font-weight: 600; padding: 10px 20px; border-radius: 0 8px 8px 0; border: 1px solid #2F3E2E; border-left: none; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background='#1f2a1f'" onmouseout="this.style.background='#2F3E2E'">
                            Cari
                        </button>
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.65rem; color: #4b5563; font-weight: 600; margin-bottom: 4px;">Dari Tanggal</label>
                        <input type="date" name="f_tgl_awal" value="<?= isset($filter['tanggal_awal']) ? html_escape($filter['tanggal_awal']) : '' ?>" class="input-tactical" style="padding: 6px 10px;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.65rem; color: #4b5563; font-weight: 600; margin-bottom: 4px;">Sampai Tanggal</label>
                        <input type="date" name="f_tgl_akhir" value="<?= isset($filter['tanggal_akhir']) ? html_escape($filter['tanggal_akhir']) : '' ?>" class="input-tactical" style="padding: 6px 10px;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.65rem; color: #4b5563; font-weight: 600; margin-bottom: 4px;">Kategori</label>
                        <select name="f_kategori" onchange="this.form.submit()" class="input-tactical" style="padding: 6px 28px 6px 10px;">
                            <option value="">Semua</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= (int) $k['id_kategori'] ?>" <?= (isset($filter['id_kategori']) && (int) $filter['id_kategori'] === (int) $k['id_kategori']) ? 'selected' : '' ?>>
                                    <?= html_escape($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.65rem; color: #4b5563; font-weight: 600; margin-bottom: 4px;">Status</label>
                        <select name="f_status" onchange="this.form.submit()" class="input-tactical" style="padding: 6px 28px 6px 10px;">
                            <option value="">Semua</option>
                            <?php foreach (array('Baru', 'Didisposisi', 'Diproses', 'Selesai') as $s): ?>
                                <option value="<?= $s ?>" <?= (isset($filter['status']) && $filter['status'] === $s) ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <button type="submit" style="background: #b8892f; color: #fff; font-weight: 700; padding: 7px 14px; border-radius: 8px; border: none; cursor: pointer; font-size: 0.8rem; transition: 0.2s;" onmouseover="this.style.background='#a17626'" onmouseout="this.style.background='#b8892f'">Filter</button>
                        <a href="<?= base_url('index.php/surat') ?>" style="background: rgba(220,38,38,0.08); border: 1px solid rgba(220,38,38,0.25); border-radius: 8px; color: #dc2626; font-weight: 600; padding: 6px 12px; text-decoration: none; font-size: 0.8rem; transition: 0.3s;" onmouseover="this.style.background='rgba(220,38,38,0.16)'" onmouseout="this.style.background='rgba(220,38,38,0.08)'">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Tabel Data -->
            <!-- Tabel Data -->
<div class="glass-panel animate-enter delay-200"
     style="padding: 0; overflow: hidden; width: 100%;">

    <div style="width: 100%; overflow-x: auto;">

        <table class="table-responsive" style="
    width: 100%;
    min-width: 820px;
    table-layout: fixed;
    border-collapse: collapse;
    font-size: 0.82rem;
    text-align: left;
    white-space: normal;
">
                        <colgroup>
                            <col style="width: 44px;">
                            <col style="width: 13%;">
                            <col style="width: 92px;">
                            <col style="width: 13%;">
                            <col style="width: 12%;">
                            <col style="width: auto;">
                            <col style="width: 96px;">
                            <col style="width: 80px;">
                            <?php if (user_can('surat_masuk', 'edit')): ?>
                                <col style="width: 112px;">
                            <?php endif; ?>
                        </colgroup>
                        <thead style="background: rgba(255, 255, 255, 0.5); color: #0f1712; border-bottom: 1px solid rgba(0,0,0,0.1);">
                            <tr>
                                <th style="padding: 12px 6px; font-weight: 600; text-align: center;">No</th>
                                <th style="padding: 12px 10px; font-weight: 600;">No. Surat</th>
                                <th style="padding: 12px 10px; font-weight: 600;">Tanggal</th>
                                <th style="padding: 12px 10px; font-weight: 600;">Pengirim</th>
                                <th style="padding: 12px 10px; font-weight: 600;">Kategori</th>
                                <th style="padding: 12px 12px; font-weight: 600;">Perihal</th>
                                <th style="padding: 12px 8px; font-weight: 600; text-align: center;">Status</th>
                                <th style="padding: 12px 8px; font-weight: 600; text-align: center;">File</th>
                                <?php if (user_can('surat_masuk', 'edit')): ?>
                                    <th style="padding: 12px 8px; font-weight: 600; text-align: center;">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody style="color: #4b5563;">
                            <?php
                            $no = 1;
                            if (!empty($surat)):
                                foreach ($surat as $row):
                                    $st = $row['status'];
                                    if ($st === 'Baru') { $badge = 'background: rgba(37,99,235,0.15); color: #2563eb; border: 1px solid rgba(37,99,235,0.3);'; }
                                    elseif ($st === 'Didisposisi') { $badge = 'background: rgba(147,51,234,0.15); color: #9333ea; border: 1px solid rgba(147,51,234,0.3);'; }
                                    elseif ($st === 'Diproses') { $badge = 'background: rgba(234,179,8,0.15); color: #ca8a04; border: 1px solid rgba(234,179,8,0.3);'; }
                                    else { $badge = 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);'; }

                                    // ==== LOGIKA KUNCI EDIT ====
                                    $is_selesai_row = (strcasecmp(trim($st), 'Selesai') === 0);
                                    $is_admin_row   = (current_role() === 'Admin');
                            ?>
                                    <tr style="border-bottom: 1px solid rgba(0,0,0,0.05); transition: 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.4)'" onmouseout="this.style.background='transparent'">
                                        <td style="padding: 12px 6px; color: #6b7280; text-align: center;"><?= $no++ ?></td>
                                        <td style="padding: 12px 10px; font-weight: 600; color: #0f1712;"><?= html_escape($row['no_surat']) ?></td>
                                        <td style="padding: 12px 10px; white-space: nowrap;"><?= date('d/m/Y', strtotime($row['tanggal_terima'])) ?></td>
                                        <td style="padding: 12px 10px;"><?= html_escape($row['pengirim']) ?></td>
                                        <td style="padding: 12px 10px;"><span style="display: inline-block; background: rgba(5,150,105,0.1); border: 1px solid rgba(5,150,105,0.2); color: #059669; padding: 2px 8px; border-radius: 4px; font-size: 0.72rem; font-weight: 700;"><?= html_escape($row['nama_kategori']) ?></span></td>
                                        <td style="padding: 12px 12px; line-height: 1.45;" title="<?= html_escape($row['perihal']) ?>"><?= html_escape($row['perihal']) ?></td>
                                        <td style="padding: 12px 8px; text-align: center;"><span style="font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; <?= $badge ?>"><?= html_escape($st) ?></span></td>
                                        <td style="padding: 12px 8px; text-align: center; white-space: nowrap;">
                                            <a href="<?= base_url('index.php/surat/download/' . $row['id_surat']) ?>" target="_blank" style="color: #2563eb; font-weight: 600; text-decoration: none; font-size: 0.8rem;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">Lihat File</a>
                                        </td>

                                        <?php if (user_can('surat_masuk', 'edit')): ?>
                                            <td style="padding: 12px 8px;">
                                                <div style="display: flex; justify-content: center; gap: 8px;">

                                                    <?php if (!$is_selesai_row): ?>
                                                        <!-- Edit biasa (status belum Selesai) -->
                                                        <a href="<?= base_url('index.php/surat/edit/' . $row['id_surat']) ?>" title="Edit Surat"
                                                            style="color: #2563eb; background: rgba(37,99,235,0.1); padding: 6px; border-radius: 6px; border: 1px solid rgba(37,99,235,0.2); transition: 0.2s;"
                                                            onmouseover="this.style.background='rgba(37,99,235,0.2)'" onmouseout="this.style.background='rgba(37,99,235,0.1)'">
                                                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                        </a>
                                                    <?php elseif ($is_admin_row): ?>
                                                        <!-- Edit (Admin) untuk surat Selesai -->
                                                        <a href="<?= base_url('index.php/surat/edit/' . $row['id_surat']) ?>" title="Edit (Admin) — perubahan akan tercatat di log"
                                                            style="color: #b8892f; background: rgba(184,137,47,0.1); padding: 6px; border-radius: 6px; border: 1px solid rgba(184,137,47,0.3); transition: 0.2s;"
                                                            onmouseover="this.style.background='rgba(184,137,47,0.2)'" onmouseout="this.style.background='rgba(184,137,47,0.1)'">
                                                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                        </a>
                                                    <?php else: ?>
                                                        <!-- Non-admin, surat Selesai → ikon kunci -->
                                                        <span title="Surat sudah Selesai — tidak dapat diedit"
                                                            style="color: #6b7280; background: rgba(107,114,128,0.1); padding: 6px; border-radius: 6px; border: 1px solid rgba(107,114,128,0.2); display: inline-flex;">
                                                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                                        </span>
                                                    <?php endif; ?>

                                                    <!-- Tombol Lihat Log Revisi (HANYA ADMIN) -->
                                                    <?php if ($is_admin_row): ?>
                                                        <a href="<?= base_url('index.php/surat/riwayat_revisi/' . $row['id_surat']) ?>" title="Lihat Log Revisi"
                                                            style="color: #6b7280; background: rgba(107,114,128,0.1); padding: 6px; border-radius: 6px; border: 1px solid rgba(107,114,128,0.2); transition: 0.2s;"
                                                            onmouseover="this.style.background='rgba(107,114,128,0.2)'" onmouseout="this.style.background='rgba(107,114,128,0.1)'">
                                                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                        </a>
                                                    <?php endif; ?>

                                                    <!-- Tombol Hapus -->
                                                    <button type="button" onclick="bukaModalHapus('<?= base_url('index.php/surat/hapus/' . $row['id_surat']) ?>')" 
                                                        title="Hapus Surat"
                                                        style="color: #dc2626; background: rgba(220,38,38,0.1); padding: 6px; border-radius: 6px; border: 1px solid rgba(220,38,38,0.2); transition: 0.2s; cursor: pointer;"
                                                        onmouseover="this.style.background='rgba(220,38,38,0.2)'" onmouseout="this.style.background='rgba(220,38,38,0.1)'">
                                                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                    </button>
                                                </div>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr>
                                        <td colspan="<?= (user_can('surat_masuk', 'edit')) ? '9' : '8' ?>" style="padding: 24px; text-align: center; color: #6b7280;">Belum ada data arsip surat / Data tidak ditemukan.</td>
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

    <!-- MODAL KONFIRMASI HAPUS (LIGHT MODE) -->
    <div id="modalHapus" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm transition-opacity duration-300">
        <div class="glass-panel" style="max-width: 420px; width: 100%; padding: 32px; border-top: 4px solid #dc2626; position: relative; text-align: center;">

            <div style="width: 64px; height: 64px; background: rgba(220,38,38,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; border: 1px solid rgba(220,38,38,0.3);">
                <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="#dc2626" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-3l-6.92-12a2 2 0 00-3.48 0l-6.92 12a2 2 0 001.74 3z" /></svg>
            </div>

            <h3 style="font-size: 1.25rem; font-weight: bold; color: #0f1712; margin-bottom: 8px;">Hapus Arsip Surat?</h3>
            <p style="font-size: 0.9rem; color: #4b5563; margin-bottom: 24px;">Data dan file scan surat ini akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p>

            <div style="display: flex; gap: 12px; justify-content: center;">
                <button type="button" onclick="tutupModal()" style="background: #e5e7eb; color: #4b5563; font-weight: 600; padding: 10px 24px; border-radius: 8px; border: 1px solid #d1d5db; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background='#d1d5db'" onmouseout="this.style.background='#e5e7eb'">
                    Batal
                </button>
                <form id="formHapus" action="" method="POST" style="margin: 0;">
                    <?= csrf_field() ?>
                    <button type="submit" style="background: linear-gradient(90deg, #dc2626, #b91c1c); color: #fff; font-weight: 800; padding: 10px 24px; border-radius: 8px; border: none; cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 20px rgba(220,38,38,0.3)';" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- PDF.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        if (window.pdfjsLib) {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        }

        function bukaModalHapus(url) {
            document.getElementById('formHapus').action = url;
            var modal = document.getElementById('modalHapus');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModal() {
            var modal = document.getElementById('modalHapus');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

    <!-- SCRIPT AI (TETAP UTUH) -->
    <script>
    (function () {
        var fileScan = document.getElementById('file_scan');
        var wrapPrev = document.getElementById('wrap-preview');
        var preview  = document.getElementById('preview-gambar');
        var btnAi    = document.getElementById('btn-ai');
        var btnUlang = document.getElementById('btn-ulang');
        var statusAi = document.getElementById('status-ai');
        var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
        var csrfHash = '<?= $this->security->get_csrf_hash() ?>';
        var urlScan  = '<?= base_url("index.php/surat/baca_scan") ?>';

        if (!fileScan || !btnAi) return;

        var aiFile = null;

        function pdfKeGambar(file) {
            return new Promise(function (resolve, reject) {
                if (!window.pdfjsLib) { reject('Pustaka PDF.js belum termuat.'); return; }
                var reader = new FileReader();
                reader.onload = function (e) {
                    var task = pdfjsLib.getDocument({ data: new Uint8Array(e.target.result) });
                    task.promise.then(function (pdf) {
                        pdf.getPage(1).then(function (page) {
                            var viewport = page.getViewport({ scale: 1.5 });
                            var canvas = document.createElement('canvas');
                            canvas.width = viewport.width;
                            canvas.height = viewport.height;
                            var ctx = canvas.getContext('2d');
                            page.render({ canvasContext: ctx, viewport: viewport }).promise.then(function () {
                                canvas.toBlob(function (blob) {
                                    if (!blob) { reject('Gagal mengubah PDF jadi gambar.'); return; }
                                    resolve(new File([blob], 'halaman1.jpg', { type: 'image/jpeg' }));
                                }, 'image/jpeg', 0.85);
                            });
                        });
                    }).catch(function (err) { reject('Gagal membuka PDF: ' + err); });
                };
                reader.readAsArrayBuffer(file);
            });
        }

        fileScan.addEventListener('change', function () {
            var f = this.files && this.files[0];
            aiFile = null;
            if (!f) { wrapPrev.classList.add('hidden'); return; }

            var isImage = f.type.indexOf('image/') === 0;
            var isPdf = f.type === 'application/pdf';

            if (isImage) {
                aiFile = f;
                var reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    wrapPrev.classList.remove('hidden');
                };
                reader.readAsDataURL(f);
                btnAi.disabled = false;
                btnAi.classList.remove('opacity-50');
                statusAi.textContent = '';
            } else if (isPdf) {
                btnAi.disabled = true;
                btnAi.classList.add('opacity-50');
                statusAi.textContent = 'Mengubah PDF jadi gambar...';
                pdfKeGambar(f).then(function (imgFile) {
                    aiFile = imgFile;
                    var r2 = new FileReader();
                    r2.onload = function (e) {
                        preview.src = e.target.result;
                        wrapPrev.classList.remove('hidden');
                    };
                    r2.readAsDataURL(imgFile);
                    btnAi.disabled = false;
                    btnAi.classList.remove('opacity-50');
                    statusAi.textContent = 'PDF siap dibaca AI (halaman 1).';
                }).catch(function (err) {
                    wrapPrev.classList.add('hidden');
                    btnAi.disabled = true;
                    btnAi.classList.add('opacity-50');
                    statusAi.innerHTML = '<span style="color:#dc2626;">✕ ' + err + '</span>';
                });
            } else {
                wrapPrev.classList.add('hidden');
                btnAi.disabled = true;
                btnAi.classList.add('opacity-50');
                statusAi.textContent = 'Format tidak didukung (pakai JPG/PNG/PDF).';
            }
            btnUlang.classList.add('hidden');
        });

        function bacaAI() {
            var f = aiFile;
            if (!f) { statusAi.textContent = 'Pilih gambar atau PDF dulu.'; return; }

            btnAi.disabled = true;
            btnUlang.disabled = true;
            statusAi.textContent = 'Membaca scan dengan AI, mohon tunggu...';

            var fd = new FormData();
            fd.append('scan', f);
            fd.append(csrfName, csrfHash);

            fetch(urlScan, { method: 'POST', body: fd, credentials: 'same-origin' })
                .then(function (r) {
                    return r.text().then(function (txt) {
                        try {
                            return JSON.parse(txt);
                        } catch (e) {
                            return { success: false, error: 'Respons server tidak valid (HTTP ' + r.status + ').' };
                        }
                    });
                })
                .then(function (j) {
                    btnAi.disabled = false;
                    btnUlang.disabled = false;
                    if (j.success && j.data) {
                        isiKolom(j.data);
                        statusAi.innerHTML = '<span style="color:#059669; font-weight:600;">✓ Berhasil dibaca. Silakan periksa kolom di bawah.</span>';
                        btnUlang.classList.remove('hidden');
                        if (j.csrf) csrfHash = j.csrf;
                    } else {
                        var errSpan = document.createElement('span');
                        errSpan.style.cssText = 'color:#dc2626; font-weight:600;';
                        errSpan.textContent = '✕ ' + (j.error || 'Gagal membaca scan.');
                        statusAi.innerHTML = '';
                        statusAi.appendChild(errSpan);
                        btnUlang.classList.remove('hidden');
                    }
                })
                .catch(function () {
                    btnAi.disabled = false;
                    btnUlang.disabled = false;
                    statusAi.innerHTML = '<span style="color:#dc2626; font-weight:600;">✕ Gagal terhubung ke server AI.</span>';
                    btnUlang.classList.remove('hidden');
                });
        }

        function isiKolom(d) {
            var pemetaan = {
                'f_no_surat': d.no_surat,
                'f_tanggal_surat': d.tanggal_surat,
                'f_pengirim': d.pengirim,
                'f_perihal': d.perihal,
                'f_ringkasan': d.ringkasan
            };
            for (var id in pemetaan) {
                var el = document.getElementById(id);
                if (!el) continue;
                var nilai = pemetaan[id];
                if (nilai !== null && nilai !== undefined && String(nilai).trim() !== '') {
                    el.value = nilai;
                    tandaiAI(el, true);
                }
            }
        }

        function tandaiAI(el, aktif) {
            if (aktif) {
                el.style.borderColor = '#059669';
                el.style.boxShadow = '0 0 10px rgba(5,150,105,0.2)';
                el.style.backgroundColor = 'rgba(5,150,105,0.1)';
                if (!el.nextElementSibling || !el.nextElementSibling.classList.contains('badge-ai')) {
                    var s = document.createElement('span');
                    s.className = 'badge-ai';
                    s.style.cssText = 'font-size:0.65rem; color:#059669; font-weight:600; margin-top:4px; display:block;';
                    s.textContent = 'diisi otomatis oleh AI';
                    el.parentNode.appendChild(s);
                }
            } else {
                el.style.borderColor = 'rgba(0,0,0,0.1)';
                el.style.boxShadow = 'none';
                el.style.backgroundColor = 'rgba(255,255,255,0.8)';
            }
        }

        btnAi.addEventListener('click', bacaAI);
        btnUlang.addEventListener('click', bacaAI);
    })();
    </script>

</body>
</html>