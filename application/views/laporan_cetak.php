<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($judul) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* CSS khusus untuk media print (menyembunyikan tombol cetak saat diprint) */
        @media print {
            @page { 
                size: A4 landscape; 
                margin: 15mm; 
            }
            .no-print { display: none !important; }
            body { background-color: white !important; padding: 0 !important; margin: 0 !important; }
            #area-cetak { box-shadow: none !important; border: none !important; padding: 0 !important; max-width: 100% !important; width: 100% !important; }
            
            /* Garis Tabel Hitam Putih Tegas */
            table { border-collapse: collapse; width: 100%; }
            th, td { border: 1px solid black !important; padding: 6px 8px; color: black !important; }
            thead { display: table-header-group; }
            tr { page-break-inside: avoid; }
        }

        /* Tipografi Khusus Kop Surat */
        .kop-surat h1 { letter-spacing: 2px; }
        .kop-garis-tebal { border-bottom: 3px solid #000; }
        .kop-garis-tipis { border-bottom: 1px solid #000; margin-top: 2px; }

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
<body class="bg-gray-200 p-8 text-gray-900">

    <div class="max-w-[1100px] mx-auto bg-white p-12 shadow-xl border border-gray-300" id="area-cetak">
        
        <!-- KOP SURAT TNI AD -->
        <div class="flex items-center justify-between mb-2">
            <div class="w-24 flex justify-center">
                <!-- Logo Yonif -->
                <img src="<?= base_url('assets/img/yonif.png') ?>" alt="Logo Yonif" class="w-20 h-20 object-contain mix-blend-multiply">
            </div>
            <div class="text-center flex-1 px-4 kop-surat">
                <h2 class="text-xl font-bold uppercase tracking-wide">TENTARA NASIONAL INDONESIA ANGKATAN DARAT</h2>
                <h1 class="text-2xl font-extrabold uppercase mt-1">YONIF 203 / ARYA KAMUNING</h1>
                <p class="text-sm font-semibold uppercase mt-1">KODAM JAYA - TANGERANG</p>
            </div>
            <div class="w-24"></div> <!-- Spacer biar teks tetap di tengah -->
        </div>
        
        <!-- Garis Ganda Kop Surat -->
        <div class="kop-garis-tebal w-full mb-1"></div>
        <div class="kop-garis-tipis w-full mb-8"></div>

        <!-- Judul Laporan -->
        <div class="text-center mb-8">
            <h3 class="text-xl font-bold uppercase underline underline-offset-4 tracking-widest"><?= html_escape($judul) ?></h3>
            <p class="text-sm font-medium mt-2">Periode: <?= date('d/m/Y', strtotime($tanggal_awal)) ?> s.d <?= date('d/m/Y', strtotime($tanggal_akhir)) ?></p>
        </div>

        <!-- Tabel Data -->
        <table class="w-full text-sm border-collapse border border-gray-800 mb-10">
            <thead class="bg-gray-100 text-gray-900">
                <tr>
                    <th class="border border-gray-800 py-2 px-3 w-12 text-center">No</th>
                    <?php if ($jenis_laporan === 'disposisi' || $jenis_laporan === 'monitoring'): ?>
                        <th class="border border-gray-800 py-2 px-3">No. Surat</th>
                        <th class="border border-gray-800 py-2 px-3">Instruksi</th>
                        <th class="border border-gray-800 py-2 px-3">Penanggung Jawab</th>
                        <th class="border border-gray-800 py-2 px-3 text-center">Tenggat</th>
                        <th class="border border-gray-800 py-2 px-3 text-center">Status</th>
                    <?php else: ?>
                        <th class="border border-gray-800 py-2 px-3 text-center">Tanggal</th>
                        <th class="border border-gray-800 py-2 px-3">No. Surat</th>
                        <th class="border border-gray-800 py-2 px-3"><?= ($jenis_laporan === 'surat_masuk') ? 'Pengirim' : 'Tujuan' ?></th>
                        <th class="border border-gray-800 py-2 px-3 text-center">Kategori</th>
                        <th class="border border-gray-800 py-2 px-3">Perihal</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                if(!empty($arsip)): 
                    foreach($arsip as $row): 
                ?>
                <tr class="hover:bg-gray-50 print:hover:bg-transparent">
                    <td class="border border-gray-800 py-2 px-3 text-center"><?= $no++ ?></td>
                    <?php if ($jenis_laporan === 'disposisi' || $jenis_laporan === 'monitoring'): ?>
                        <td class="border border-gray-800 py-2 px-3 font-semibold"><?= html_escape($row['no_surat']) ?></td>
                        <td class="border border-gray-800 py-2 px-3"><?= html_escape($row['instruksi']) ?></td>
                        <td class="border border-gray-800 py-2 px-3"><?= html_escape($row['nama_penanggung']) ?></td>
                        <td class="border border-gray-800 py-2 px-3 text-center whitespace-nowrap"><?= !empty($row['tenggat']) ? date('d/m/Y', strtotime($row['tenggat'])) : '—' ?></td>
                        <td class="border border-gray-800 py-2 px-3 text-center font-bold"><?= html_escape($row['status']) ?></td>
                    <?php else: ?>
                        <td class="border border-gray-800 py-2 px-3 text-center whitespace-nowrap">
                            <?= ($jenis_laporan === 'surat_masuk') ? date('d/m/Y', strtotime($row['tanggal_terima'])) : date('d/m/Y', strtotime($row['tanggal_keluar'])) ?>
                        </td>
                        <td class="border border-gray-800 py-2 px-3 font-semibold"><?= html_escape($row['no_surat']) ?></td>
                        <td class="border border-gray-800 py-2 px-3"><?= ($jenis_laporan === 'surat_masuk') ? html_escape($row['pengirim']) : html_escape($row['tujuan']) ?></td>
                        <td class="border border-gray-800 py-2 px-3 text-center"><?= html_escape($row['nama_kategori']) ?></td>
                        <td class="border border-gray-800 py-2 px-3"><?= html_escape($row['perihal']) ?></td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="6" class="border border-gray-800 py-8 text-center text-gray-600 font-bold italic">
                        Tidak ada data arsip pada periode tanggal tersebut.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Tanda Tangan Formal -->
        <div class="flex justify-end mt-12">
            <div class="text-center w-auto mr-10">
                <p class="mb-2 text-sm">Tangerang, <?= date('d F Y') ?></p>
                <p class="mb-16 text-sm">Mengetahui,<br><span class="font-bold">KOMANDAN BRIGIF 1/JAYA SAKTI</span></p>
                <p class="font-bold underline text-sm whitespace-nowrap uppercase">LETKOL INF YULIUS DWI PUTRANTO UTAMA SIGAR</p>
                <p class="text-xs">NRP 11090026160788</p>
            </div>
        </div>

    </div>

    <!-- Tombol Aksi (Akan hilang saat diprint / Ctrl+P) -->
    <div class="max-w-[1100px] mx-auto mt-8 flex justify-center no-print gap-4 pb-10">
        <button onclick="window.print()" class="bg-[#d4af37] hover:bg-yellow-500 text-black font-extrabold py-3 px-8 rounded-lg shadow-lg flex items-center transition transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
            Cetak Laporan / Simpan PDF
        </button>
        <button onclick="window.close()" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition">
            Tutup Tab
        </button>
    </div>

    <!-- Script untuk memicu dialog print otomatis saat halaman terbuka -->
    <script>
        window.onload = function() {
            // Beri jeda sedikit agar logo & font termuat sempurna sebelum print dialog muncul
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>

</body>
</html>