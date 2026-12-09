<?php
/**
 * Sidebar navigasi bersama.
 */
if (!isset($aktif)) { $aktif = ''; }

$menu = array(
    array('label' => 'Dashboard',          'url' => 'dashboard',     'modul' => 'dashboard',  'ikon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'),
    array('label' => 'Surat Masuk',        'url' => 'surat',         'modul' => 'surat_masuk', 'ikon' => 'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4'),
    array('label' => 'Surat Keluar',       'url' => 'surat_keluar',  'modul' => 'surat_keluar', 'ikon' => 'M12 19l9 2-9-18-9 18 9-2zm0 0v-8'),
    array('label' => 'Disposisi',          'url' => 'disposisi',     'modul' => 'disposisi', 'ikon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'),
    array('label' => 'Monitoring',         'url' => 'monitoring',    'modul' => 'monitoring', 'ikon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'),
    array('label' => 'Arsip Surat',        'url' => 'arsip',         'modul' => 'arsip', 'ikon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4'),
    array('label' => 'Laporan',            'url' => 'laporan',       'modul' => 'laporan', 'ikon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'),
    array('label' => 'Data Kategori',      'url' => 'kategori',      'modul' => 'kategori', 'ikon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'),
    array('label' => 'Pengguna',           'url' => 'pengguna',      'modul' => 'pengguna', 'ikon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'),
);
?>

<style>
    /* CSS Khusus Mobile untuk Sidebar */
    @media (max-width: 1024px) {
        #main-sidebar {
            position: fixed !important;
            left: -100% !important;
            top: 0;
            height: 100vh !important;
            transition: left 0.3s ease-in-out;
            z-index: 50;
        }
        #main-sidebar.active {
            left: 0 !important;
        }
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 40;
            backdrop-filter: blur(2px);
        }
        #sidebar-overlay.active {
            display: block;
        }
    }
</style>

<!-- Overlay Gelap saat Sidebar dibuka di HP -->
<div id="sidebar-overlay" onclick="toggleSidebar()"></div>

<!-- TOMBOL HAMBURGER (Hanya muncul di HP) -->
<button onclick="toggleSidebar()" class="lg:hidden fixed top-4 left-4 z-[60] p-2 bg-white/80 backdrop-blur-md border border-gray-200 rounded-lg shadow-lg text-[#2F3E2E]">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
</button>

<!-- SIDEBAR KACA BENING -->
<aside id="main-sidebar" class="w-64 flex-shrink-0 flex flex-col bg-white/10 backdrop-blur-2xl border-r border-white/20 shadow-[4px_0_24px_rgba(0,0,0,0.1)] z-20 relative h-screen sticky top-0">
    
    <!-- Ornamen Garis Sudut Militer -->
    <div class="absolute top-4 right-4 w-6 h-6 border-t-2 border-r-2 border-[#b8892f] opacity-60"></div>
    <div class="absolute bottom-4 left-4 w-6 h-6 border-b-2 border-l-2 border-[#b8892f] opacity-60"></div>

    <!-- Header / Logo -->
    <div class="p-6 text-center border-b border-white/20 relative overflow-hidden">
        <div class="flex justify-center mb-2">
            <img src="<?= base_url('assets/img/yonif.png') ?>" alt="Logo Yonif" class="h-16 w-auto object-contain logo-glowing drop-shadow-[0_0_10px_rgba(212,175,55,0.4)]" style="mix-blend-mode: screen;">
        </div>
        <h1 class="text-xl font-extrabold tracking-widest text-[#b8892f] drop-shadow-md" style="font-family: 'Black Ops One', sans-serif;">E-ARSIP</h1>
        <p class="text-[10px] text-[#2F3E2E] font-bold uppercase tracking-widest mt-1">Yonif 203 / AK</p>
        
        <?php if (is_logged_in()): ?>
            <div class="mt-3 inline-flex items-center gap-2 bg-white/30 border border-white/40 rounded-full px-3 py-1 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-green-600 animate-pulse"></span>
                <span class="text-xs text-[#0f1712] font-bold"><?= html_escape(ucfirst(current_username())) ?></span>
                <span class="bg-[#b8892f] text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm"><?= html_escape(current_role()) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Menu Navigasi -->
    <nav class="mt-2 flex-1 overflow-y-auto custom-scrollbar pb-6">
        <?php
        $menu_by_url = array();
        foreach ($menu as $m) { $menu_by_url[$m['url']] = $m; }

        $grup_menu = array(
            ''                     => array('dashboard'),
            'Data Master'          => array('kategori', 'pengguna'),
            'Transaksi'            => array('surat', 'surat_keluar', 'disposisi'),
            'Monitoring & Laporan' => array('monitoring', 'arsip', 'laporan'),
        );

        foreach ($grup_menu as $judul => $urls):
            $tampil = array();
            foreach ($urls as $u) {
                if (isset($menu_by_url[$u]) && user_can($menu_by_url[$u]['modul'], 'view')) {
                    $tampil[] = $menu_by_url[$u];
                }
            }
            if (empty($tampil)) { continue; }
        ?>
            <?php if ($judul !== ''): ?>
                <p class="px-6 pt-5 pb-2 text-[10px] font-bold uppercase tracking-[0.2em] text-[#b8892f]"><?= html_escape($judul) ?></p>
            <?php endif; ?>

            <?php foreach ($tampil as $m): ?>
                <?php $isActive = ($aktif === $m['url']); ?>
                <a href="<?= base_url('index.php/' . $m['url']) ?>"
                    class="group block py-2.5 px-6 text-sm transition-all duration-300 flex items-center relative overflow-hidden
                    <?= $isActive ? 'bg-gradient-to-r from-[#b8892f]/20 to-transparent text-[#b8892f] border-l-4 border-[#b8892f] font-bold' : 'text-[#2F3E2E] hover:text-[#0f1712] border-l-4 border-transparent hover:bg-white/20 font-semibold' ?>">
                    
                    <!-- Efek Kilau Saat Hover -->
                    <div class="absolute inset-0 bg-white/20 translate-x-[-100%] group-hover:translate-x-0 transition-transform duration-300 ease-out"></div>

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3 flex-shrink-0 transition-transform duration-300 group-hover:scale-110 <?= $isActive ? 'text-[#b8892f]' : 'text-[#4b5563] group-hover:text-[#b8892f]' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="<?= $m['ikon'] ?>" />
                    </svg>
                    <span class="relative z-10"><?= $m['label'] ?></span>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>

    <!-- Logout -->
    <div class="border-t border-white/20 p-4 bg-white/10">
        <a href="<?= base_url('index.php/auth/logout') ?>"
            class="flex items-center justify-center gap-2 w-full py-2.5 px-4 text-sm font-bold text-red-600 bg-red-50/50 hover:bg-red-100/80 hover:text-red-700 border border-red-200 rounded-lg transition-all duration-300 backdrop-blur-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
            Logout
        </a>
    </div>
</aside>

<script>
    function toggleSidebar() {
        document.getElementById('main-sidebar').classList.toggle('active');
        document.getElementById('sidebar-overlay').classList.toggle('active');
    }
</script>