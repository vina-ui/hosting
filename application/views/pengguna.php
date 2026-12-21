<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Pengguna - E-Arsip Yonif 203</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.1"></script>
    <style>
        * { box-sizing: border-box; }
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
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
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
            border-radius: 12px;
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
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(15, 23, 18, 0.2);
            color: #0f1712;
            transition: 0.3s;
            outline: none;
        }
        .input-tactical::placeholder { color: #9ca3af; }
        .input-tactical:focus { border-color: #b8892f; box-shadow: 0 0 0 3px rgba(184, 137, 47, 0.2); }

        .btn-gold {
            background: linear-gradient(90deg, #b8892f, #d4af37);
            color: #fff;
            font-weight: 800;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(184, 137, 47, 0.3); }

        .btn-cari {
            background: #2F3E2E; color: #fff; font-weight: 600;
            padding: 10px 20px; border-radius: 0 8px 8px 0;
            border: 1px solid #2F3E2E; cursor: pointer; transition: 0.3s;
        }
        .btn-cari:hover { background: #3d5039; }

        .btn-aksi { display: inline-flex; padding: 6px; border-radius: 6px; transition: 0.2s; cursor: pointer; }
        .btn-edit { color: #2563eb; background: rgba(37, 99, 235, 0.12); border: 1px solid rgba(37, 99, 235, 0.3); }
        .btn-edit:hover { background: rgba(37, 99, 235, 0.25); }
        .btn-hapus { color: #dc2626; background: rgba(220, 38, 38, 0.12); border: 1px solid rgba(220, 38, 38, 0.3); }
        .btn-hapus:hover { background: rgba(220, 38, 38, 0.25); }

        .baris-data { border-bottom: 1px solid rgba(0, 0, 0, 0.05); transition: 0.2s; }
        .baris-data:hover { background: rgba(255, 255, 255, 0.6); }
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
        <?php $this->load->view('_sidebar', array('aktif' => 'pengguna')); ?>
    </div>

    <div class="main-wrapper">
        <?php $this->load->view('_topbar', array('judul' => 'Pengelolaan Pengguna')); ?>

        <main class="content-area custom-scrollbar">

            <!-- Flashdata -->
            <div class="animate-enter">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="bg-emerald-100/80 border-l-4 border-emerald-600 text-emerald-800 p-4 mb-6 rounded-r-lg backdrop-blur-md">
                        <?= html_escape($this->session->flashdata('success')) ?>
                    </div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="bg-red-100/80 border-l-4 border-red-600 text-red-800 p-4 mb-6 rounded-r-lg backdrop-blur-md">
                        <?= html_escape($this->session->flashdata('error')) ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Header & Pencarian -->
            <div class="animate-enter delay-100" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px;">
                <a href="<?= base_url('index.php/pengguna/tambah') ?>" class="btn-gold" style="padding: 10px 24px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem; letter-spacing: 1px;">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    TAMBAH PENGGUNA
                </a>

                <form action="<?= base_url('index.php/pengguna') ?>" method="GET" style="display: flex;">
                    <input type="text" name="keyword" value="<?= isset($keyword) ? html_escape($keyword) : '' ?>"
                        placeholder="Cari username / peran..."
                        class="input-tactical"
                        style="border-radius: 8px 0 0 8px; padding: 10px 16px; border-right: none; width: 250px;">
                    <button type="submit" class="btn-cari">Cari</button>
                </form>
            </div>

            <!-- Tabel Pengguna -->
            <div class="glass-panel animate-enter delay-200" style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left;">
                    <thead style="background: rgba(255, 255, 255, 0.4); color: #0f1712; border-bottom: 1px solid rgba(0,0,0,0.1);">
                        <tr>
                            <th style="padding: 14px 8px; font-weight: 600; width: 48px; text-align: center;">No</th>
                            <th style="padding: 14px 20px; font-weight: 600;">Username</th>
                            <th style="padding: 14px 20px; font-weight: 600; text-align: center;">Peran</th>
                            <th style="padding: 14px 20px; font-weight: 600; text-align: center; width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody style="color: #4b5563;">
                        <?php $no = 1; if (!empty($daftar)): foreach ($daftar as $u):
                            $warna = ($u['role'] === 'Pimpinan') ? 'background: rgba(147,51,234,0.15); color: #9333ea; border: 1px solid rgba(147,51,234,0.3);'
                                  : (($u['role'] === 'Admin') ? 'background: rgba(37,99,235,0.15); color: #2563eb; border: 1px solid rgba(37,99,235,0.3);' : 'background: rgba(5,150,105,0.15); color: #059669; border: 1px solid rgba(5,150,105,0.3);');
                            $sendiri = ((int) $u['id_user'] === (int) current_user_id());
                        ?>
                            <tr class="baris-data">
                                <td style="padding: 14px 8px; color: #6b7280; text-align: center;"><?= $no++ ?></td>
                                <td style="padding: 16px 24px; font-weight: 600; color: #0f1712;">
                                    <?= html_escape($u['username']) ?>
                                    <?php if ($sendiri): ?><span style="font-size: 0.7rem; color: #6b7280; font-weight: normal; margin-left: 8px;">(Anda)</span><?php endif; ?>
                                </td>
                                <td style="padding: 16px 24px; text-align: center;">
                                    <span style="font-size: 0.75rem; font-weight: 700; padding: 4px 12px; border-radius: 9999px; <?= $warna ?>"><?= html_escape($u['role']) ?></span>
                                </td>
                                <td style="padding: 16px 24px; text-align: center;">
                                    <div style="display: flex; justify-content: center; gap: 10px;">
                                        <a href="<?= base_url('index.php/pengguna/edit/' . $u['id_user']) ?>" title="Edit" class="btn-aksi btn-edit">
                                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </a>
                                        <?php if (!$sendiri): ?>
                                            <button type="button" title="Hapus" class="btn-aksi btn-hapus"
                                                onclick="bukaModalHapus('<?= base_url('index.php/pengguna/hapus/' . $u['id_user']) ?>', 'Hapus Pengguna?', 'Akun <?= html_escape($u['username']) ?> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.')">
                                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="4" style="padding: 24px; text-align: center; color: #6b7280;">Tidak ada pengguna.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

    <!-- Modal Konfirmasi Hapus (dipakai bersama) -->
    <?php $this->load->view('_modal_hapus'); ?>

</body>
</html>