<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - E-Arsip Yonif 203</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.1"></script>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; padding: 24px;
            font-family: 'Inter', sans-serif;
            background-color: #d3d1c1;
            color: #1f2937;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .bg-cover-img {
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: cover; z-index: -1;
        }

        .glass-panel-edit {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            position: relative;
        }

        /* Ornamen sudut */
        .corner-line { position: absolute; width: 24px; height: 24px; opacity: 0.8; }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-enter { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        .label-form {
            display: block; font-size: 0.75rem; font-weight: 600; color: #4b5563;
            margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;
        }
        .input-terang {
            width: 100%;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(15, 23, 18, 0.2);
            border-radius: 8px; padding: 12px 16px;
            color: #0f1712; font-size: 1rem; outline: none; transition: 0.3s;
        }
        .input-terang:focus { border-color: #b8892f; box-shadow: 0 0 0 3px rgba(184, 137, 47, 0.2); }

        .btn-emas {
            background: linear-gradient(90deg, #b8892f, #d4af37);
            color: #fff; font-weight: 800; padding: 12px 24px;
            border-radius: 8px; border: none; cursor: pointer;
            transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;
        }
        .btn-emas:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(184, 137, 47, 0.3); }

        .link-batal { color: #6b7280; font-weight: 600; text-decoration: none; transition: 0.3s; font-size: 0.9rem; }
        .link-batal:hover { color: #0f1712; }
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

    <div class="glass-panel-edit animate-enter">
        <!-- Sudut komando -->
        <div class="corner-line" style="top: 12px; left: 12px; border-top: 2px solid #b8892f; border-left: 2px solid #b8892f;"></div>
        <div class="corner-line" style="top: 12px; right: 12px; border-top: 2px solid #b8892f; border-right: 2px solid #b8892f;"></div>
        <div class="corner-line" style="bottom: 12px; left: 12px; border-bottom: 2px solid #b8892f; border-left: 2px solid #b8892f;"></div>
        <div class="corner-line" style="bottom: 12px; right: 12px; border-bottom: 2px solid #b8892f; border-right: 2px solid #b8892f;"></div>

        <h2 class="text-2xl font-bold mb-2 text-center tracking-wide" style="color: #0f1712;">Edit Kategori</h2>
        <p class="text-center text-xs uppercase tracking-widest mb-8" style="color: #6b7280;">Perbarui Data Master</p>

        <form action="<?= base_url('index.php/kategori/edit/' . $kategori_item['id_kategori']) ?>" method="POST">
            <?= csrf_field() ?>

            <div style="margin-bottom: 24px;">
                <label class="label-form">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="<?= html_escape($kategori_item['nama_kategori']) ?>" class="input-terang" required>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 32px;">
                <a href="<?= base_url('index.php/kategori') ?>" class="link-batal">&larr; Batal</a>
                <button type="submit" class="btn-emas">Update Data</button>
            </div>
        </form>
    </div>

</body>
</html>