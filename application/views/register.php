<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — E-Arsip Yonif 203/AK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: #d3d1c1; /* Warna cadangan kalau gambar belum load */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }
        
        .font-militer { font-family: 'Black Ops One', sans-serif; }

        /* CSS UNTUK GAMBAR BACKGROUND FULL */
        .bg-cover-img {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        /* PANEL KACA PUTIH TRANSPARAN */
        .glass-panel {
            background: rgba(255, 255, 255, 0.15); /* Putih transparan 15% */
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
            animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ORNAMEN SUDUT EMAS */
        .corner-line {
            position: absolute;
            width: 30px;
            height: 30px;
            border-color: #d4af37;
            opacity: 0.9;
            transition: all 0.3s ease;
        }
        .glass-panel:hover .corner-line {
            opacity: 1;
            width: 40px;
            height: 40px;
        }

        /* INPUT FORM */
        .input-tactical {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: #fff;
            transition: all 0.3s ease;
        }
        .input-tactical:focus {
            background: rgba(0, 0, 0, 0.6);
            border-color: #d4af37;
            outline: none;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
        }
        .input-tactical::placeholder { color: #a3b8a6; }

        /* TOMBOL EMAS */
        .btn-shimmer {
            background: linear-gradient(90deg, #d4af37, #f3d164, #d4af37);
            background-size: 200% auto;
            color: #111a14;
            transition: 0.5s;
        }
        .btn-shimmer:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.4);
        }
        .btn-shimmer:active {
            transform: translateY(1px);
        }

        /* Efek Logo */
        .logo-glowing {
            mix-blend-mode: screen;
            filter: drop-shadow(0px 0px 15px rgba(212, 175, 55, 0.6));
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

<body class="min-h-screen flex items-center justify-center p-4 sm:p-8 overflow-y-auto">

    <!-- GANTI BACKGROUND IMAGE PAKAI TAG IMG INI -->
    <img src="<?= base_url('assets/img/bg-tni-v4.png') ?>" alt="Background TNI" class="bg-cover-img">

    <!-- PANEL KACA PUTIH -->
    <div class="glass-panel w-full max-w-[440px] rounded-2xl relative p-8 sm:p-10 my-auto mt-10 mb-10 z-10">
        
        <div class="corner-line top-3 left-3 border-t-2 border-l-2 rounded-tl-sm"></div>
        <div class="corner-line top-3 right-3 border-t-2 border-r-2 rounded-tr-sm"></div>
        <div class="corner-line bottom-3 left-3 border-b-2 border-l-2 rounded-bl-sm"></div>
        <div class="corner-line bottom-3 right-3 border-b-2 border-r-2 rounded-br-sm"></div>

        <div class="text-center mb-6 relative z-10">
            <!-- Logo Yonif PNG + Efek Glow -->
            <div class="flex justify-center mb-2">
                <img src="<?= base_url('assets/img/yonif.png') ?>" alt="Logo Yonif 203" class="logo-glowing h-24 w-auto object-contain">
            </div>
            
            <h1 class="font-militer text-2xl text-[#0f1712] tracking-widest drop-shadow-sm mb-1 mt-2">DAFTAR AKUN</h1>
            <p class="text-[#2F3E2E] text-xs tracking-[0.1em] font-bold uppercase">E-Arsip Yonif 203</p>
        </div>

        <h2 class="text-base font-bold text-[#0f1712] mb-6 text-center border-b border-[#0f1712]/20 pb-3">Formulir Personel Baru</h2>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="bg-red-500/20 border-l-4 border-red-500 text-red-900 px-4 py-3 rounded-r-lg mb-5 text-sm" role="alert">
                <?= html_escape($this->session->flashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('index.php/auth/register') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>

            <div>
                <label class="block text-xs font-bold text-[#0f1712] mb-1.5 uppercase tracking-wider" for="username">Username</label>
                <input
                    class="input-tactical w-full rounded-md py-3 px-4 text-sm"
                    id="username" name="username" type="text" placeholder="Buat Username (3-50 karakter)"
                    autocomplete="username" autofocus required>
                <p class="text-[10px] text-[#2F3E2E] font-semibold mt-1">Huruf, angka, titik, atau underscore.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0f1712] mb-1.5 uppercase tracking-wider" for="password">Password</label>
                <div class="relative">
                    <input
                        class="input-tactical w-full rounded-md py-3 pl-4 pr-20 text-sm"
                        id="password" name="password" type="password" placeholder="Minimal 6 karakter"
                        autocomplete="new-password" required>
                    <button type="button" data-toggle="password"
                        class="absolute inset-y-0 right-0 px-4 text-xs font-bold text-[#d4af37] hover:text-[#b8892f] transition-colors focus:outline-none"
                        aria-controls="password" aria-pressed="false">
                        LIHAT
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#0f1712] mb-1.5 uppercase tracking-wider" for="konfirmasi_password">Konfirmasi Password</label>
                <div class="relative">
                    <input
                        class="input-tactical w-full rounded-md py-3 pl-4 pr-20 text-sm"
                        id="konfirmasi_password" name="konfirmasi_password" type="password" placeholder="Ulangi password"
                        autocomplete="new-password" required>
                    <button type="button" data-toggle="konfirmasi_password"
                        class="absolute inset-y-0 right-0 px-4 text-xs font-bold text-[#d4af37] hover:text-[#b8892f] transition-colors focus:outline-none"
                        aria-controls="konfirmasi_password" aria-pressed="false">
                        LIHAT
                    </button>
                </div>
            </div>

            <button
                class="btn-shimmer w-full font-extrabold text-sm py-3.5 px-4 rounded-md uppercase tracking-widest mt-4"
                type="submit">
                Daftar Sekarang
            </button>
        </form>

        <div class="mt-6 text-center border-t border-[#0f1712]/20 pt-5">
            <p class="text-xs text-[#2F3E2E] font-bold">
                Sudah punya akses?
                <a href="<?= base_url('index.php/auth') ?>" class="text-[#b8892f] hover:text-[#8a661f] font-bold uppercase tracking-wider transition-colors ml-1">
                    Login
                </a>
            </p>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-toggle]').forEach(function (tombol) {
            var input = document.getElementById(tombol.getAttribute('data-toggle'));
            tombol.addEventListener('click', function () {
                var tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                tombol.textContent = tampil ? 'SEMBUNYI' : 'LIHAT';
                tombol.setAttribute('aria-pressed', tampil ? 'true' : 'false');
            });
        });
    </script>
</body>

</html>