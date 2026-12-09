<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Surat Masuk - E-Arsip Yonif 203</title>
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
        .content-area { padding: 24px; flex: 1; overflow-y: auto; display: flex; justify-content: center; align-items: flex-start; }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1), 0 0 30px rgba(212, 175, 55, 0.05);
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 800px;
            position: relative;
        }

        /* Ornamen Sudut */
        .corner-line { position: absolute; width: 24px; height: 24px; border-color: #b8892f; opacity: 0.8; }

        .text-gold {
            background: linear-gradient(to right, #b8892f, #d4af37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: bold;
        }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-enter { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        .input-tactical {
            width: 100%; background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(0,0,0,0.1);
            border-radius: 8px; padding: 12px 16px; color: #1f2937; font-size: 0.95rem; outline: none; transition: 0.3s;
        }
        .input-tactical:focus { border-color: #b8892f; box-shadow: 0 0 15px rgba(184,137,47,0.2); background: #fff; }
        .input-tactical::placeholder { color: #9ca3af; }
        
        select.input-tactical { appearance: none; background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23b8892f%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E"); background-repeat: no-repeat; background-position: right 1rem top 50%; background-size: 0.65rem auto; }

        .btn-gold {
            background: linear-gradient(90deg, #b8892f, #d4af37); color: #fff; font-weight: 800;
            padding: 12px 24px; border-radius: 8px; border: none; cursor: pointer; transition: 0.3s;
            text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;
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
        <?php $this->load->view('_sidebar', array('aktif' => 'surat')); ?>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('_topbar', array('judul' => 'Edit Surat Masuk')); ?>

        <main class="content-area custom-scrollbar">
            
            <div class="glass-panel animate-enter">
                <!-- Sudut Komando -->
                <div class="corner-line" style="top: 12px; left: 12px; border-top: 2px solid #b8892f; border-left: 2px solid #b8892f;"></div>
                <div class="corner-line" style="top: 12px; right: 12px; border-top: 2px solid #b8892f; border-right: 2px solid #b8892f;"></div>
                <div class="corner-line" style="bottom: 12px; left: 12px; border-bottom: 2px solid #b8892f; border-left: 2px solid #b8892f;"></div>
                <div class="corner-line" style="bottom: 12px; right: 12px; border-bottom: 2px solid #b8892f; border-right: 2px solid #b8892f;"></div>

                <h2 class="text-2xl font-bold mb-2 text-center text-[#0f1712] tracking-wide">Edit Arsip Surat Masuk</h2>
                <p class="text-center text-xs text-[#2F3E2E] font-bold uppercase tracking-widest mb-8">Perbarui Data Dokumen</p>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg text-sm">
                        <?= html_escape($this->session->flashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('index.php/surat/edit/' . $surat_item['id_surat']) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #4b5563; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Nomor Surat</label>
                            <input type="text" name="no_surat" value="<?= html_escape($surat_item['no_surat']) ?>" class="input-tactical" required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #4b5563; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Tanggal Surat</label>
                            <input type="date" name="tanggal_surat" value="<?= html_escape($surat_item['tanggal_surat']) ?>" class="input-tactical" required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #4b5563; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Tanggal Terima</label>
                            <input type="date" name="tanggal_terima" value="<?= html_escape($surat_item['tanggal_terima']) ?>" class="input-tactical" required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #4b5563; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Pengirim</label>
                            <input type="text" name="pengirim" value="<?= html_escape($surat_item['pengirim']) ?>" class="input-tactical" required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #4b5563; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Status</label>
                            <div class="input-tactical" style="background: #f3f4f6; color: #4b5563; border-color: #d1d5db;"><?= html_escape($surat_item['status']) ?></div>
                            <p style="font-size: 0.65rem; color: #6b7280; margin-top: 6px;">Diperbarui otomatis mengikuti disposisi.</p>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #4b5563; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Kategori Surat</label>
                            <select name="id_kategori" class="input-tactical" required>
                                <?php foreach ($kategori as $k): ?>
                                <option value="<?= (int) $k['id_kategori'] ?>" <?= ((int) $k['id_kategori'] === (int) $surat_item['id_kategori']) ? 'selected' : '' ?>>
                                    <?= html_escape($k['nama_kategori']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #4b5563; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Perihal</label>
                        <textarea name="perihal" rows="3" class="input-tactical" required><?= html_escape($surat_item['perihal']) ?></textarea>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #4b5563; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Ringkasan (opsional)</label>
                        <textarea name="ringkasan" rows="3" class="input-tactical"><?= html_escape($surat_item['ringkasan']) ?></textarea>
                    </div>

                    <div style="margin-bottom: 32px; padding: 20px; border: 1px dashed rgba(184,137,47,0.4); border-radius: 8px; background: rgba(255,255,255,0.5);">
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #b8892f; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;">Ganti File Scan (Opsional)</label>
                        <p style="font-size: 0.75rem; color: #4b5563; margin-bottom: 12px;">Kosongkan jika tidak ingin mengubah file scan. File saat ini: 
                            <a href="<?= base_url('index.php/surat/download/' . $surat_item['id_surat']) ?>" target="_blank" style="color: #2563eb; font-weight: 700; text-decoration: underline;">Lihat File</a>
                        </p>
                        <input type="file" name="file_scan" accept=".pdf, .jpg, .jpeg, .png"
                            class="input-tactical">
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(0,0,0,0.1); padding-top: 24px;">
                        <a href="<?= base_url('index.php/surat') ?>" style="color: #4b5563; font-weight: 600; text-decoration: none; transition: 0.3s; font-size: 0.9rem;" onmouseover="this.style.color='#0f1712'" onmouseout="this.style.color='#4b5563'">
                            &larr; Kembali
                        </a>
                        <button type="submit" class="btn-gold">
                            Update Arsip
                        </button>
                    </div>
                </form>
            </div>

        </main>
    </div>

</body>
</html>