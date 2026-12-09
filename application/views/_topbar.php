<?php
/**
 * Topbar bersama: judul halaman + ikon lonceng notifikasi
 */
if (!isset($judul)) { $judul = ''; }

// Ambil jumlah notifikasi belum dibaca
$belum_dibaca = $this->Notifikasi_model->jumlah_belum_dibaca(current_user_id());
?>
<!-- TOPBAR PUTIH TRANSPARAN -->
<header class="bg-white/60 backdrop-blur-md border-b border-white/40 sticky top-0 z-30 px-4 sm:px-8 py-3 sm:py-4 flex justify-between items-center shadow-sm transition-all duration-300">
    
    <!-- Judul Halaman -->
    <div class="flex items-center gap-3 ml-10 lg:ml-0"> <!-- ml-10 biar ga ketutupan tombol hamburger -->
        <!-- Ornamen garis militer -->
        <div class="hidden sm:flex flex-col gap-1">
            <span class="w-6 h-0.5 bg-[#b8892f]"></span>
            <span class="w-3 h-0.5 bg-[#b8892f]/50"></span>
        </div>
        <h2 class="text-base sm:text-xl font-bold text-[#0f1712] tracking-wide truncate max-w-[150px] sm:max-w-none" style="font-family: 'Inter', sans-serif;"><?= html_escape($judul) ?></h2>
    </div>

    <!-- Area Kanan: User & Notifikasi -->
    <div class="flex items-center gap-2 sm:gap-6">
        
        <!-- Status Personel (Desktop) -->
        <div class="hidden md:flex items-center gap-3 bg-white/50 border border-white/60 rounded-full py-1.5 px-4 shadow-sm">
            <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
            <span class="text-xs text-[#0f1712] font-bold tracking-wide">
                <?= html_escape(ucfirst(current_username())) ?>
            </span>
            <span class="bg-[#b8892f] text-white text-[10px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider">
                <?= html_escape(current_role()) ?>
            </span>
        </div>

        <!-- Lonceng Notifikasi -->
        <a href="<?= base_url('index.php/notifikasi') ?>" title="Notifikasi" 
           class="relative group p-2 rounded-full hover:bg-black/5 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-[#b8892f]/50">
            
            <!-- Ikon Lonceng -->
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-5 w-5 sm:h-6 sm:w-6 text-[#4b5563] group-hover:text-[#b8892f] transition-colors duration-300 <?= $belum_dibaca > 0 ? 'animate-pulse' : '' ?>" 
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>

            <!-- Badge Notifikasi -->
            <?php if ($belum_dibaca > 0): ?>
                <span class="absolute top-0 right-0 flex h-4 w-4">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-4 w-4 bg-red-600 border-2 border-white text-white text-[9px] font-bold items-center justify-center shadow-lg">
                        <?= $belum_dibaca > 99 ? '99' : $belum_dibaca ?>
                    </span>
                </span>
            <?php endif; ?>
        </a>
    </div>
</header>