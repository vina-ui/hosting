<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Hak Akses Per Peran (Role-Based Access Control)
|--------------------------------------------------------------------------
| Semua aturan "siapa boleh melakukan apa" didefinisikan di sini, di satu
| tempat, supaya mudah diubah tanpa perlu menyentuh banyak file controller.
|
| CARA PAKAI:
|   'modul' => array(
|       'aksi' => array('Peran', 'Yang', 'Boleh'),
|   )
|
| Peran yang berlaku saat ini: Pimpinan, Admin, Staf.
| - view    : boleh melihat halaman/daftar
| - create  : boleh menambah data
| - edit    : boleh mengubah data
| - delete  : boleh menghapus data
|
| Kalau nanti ada modul baru (Disposisi, Monitoring, dst.), tinggal tambahkan
| baris modulnya di sini, lalu panggil user_can() di controller/view-nya.
*/

$permissions = array(

    // Dashboard — semua peran boleh melihat ringkasan
    'dashboard' => array(
        'view' => array('Pimpinan', 'Admin', 'Staf'),
    ),

    // Surat Masuk — semua boleh lihat, hanya Admin yang mengelola
    'surat_masuk' => array(
        'view'   => array('Pimpinan', 'Admin', 'Staf'),
        'create' => array('Admin'),
        'edit'   => array('Admin'),
        'delete' => array('Admin'),
    ),

    // Surat Keluar — semua boleh lihat, hanya Admin yang mengelola
    'surat_keluar' => array(
        'view'   => array('Pimpinan', 'Admin', 'Staf'),
        'create' => array('Admin'),
        'edit'   => array('Admin'),
        'delete' => array('Admin'),
    ),

    // Kategori (data induk) — hanya Admin
    'kategori' => array(
        'view'   => array('Admin'),
        'create' => array('Admin'),
        'edit'   => array('Admin'),
        'delete' => array('Admin'),
    ),

    // Laporan — untuk Pimpinan dan Admin (Staf tidak perlu rekap)
    'laporan' => array(
        'view' => array('Pimpinan', 'Admin'),
    ),

    // Disposisi — Pimpinan membuat & memberi arahan; semua boleh lihat; hanya Pimpinan boleh ubah
    'disposisi' => array(
        'view'   => array('Pimpinan', 'Admin', 'Staf'),
        'create' => array('Pimpinan'),
        'edit'   => array('Pimpinan'),
    ),

    // Monitoring — semua boleh lihat (Staf lihat tugasnya, Pimpinan/Admin lihat semua);
    // Staf boleh memperbarui status tugasnya; hasil tindak lanjut boleh diisi Staf & Pimpinan
    'monitoring' => array(
        'view'         => array('Pimpinan', 'Admin', 'Staf'),
        'update_status' => array( 'Staf'),
        'update_hasil'  => array('Staf'),
    ),

    // Arsip Surat — gabungan surat masuk + keluar, semua boleh cari & lihat
    'arsip' => array(
        'view' => array('Pimpinan', 'Admin', 'Staf'),
    ),

    // Notifikasi — semua peran
    'notifikasi' => array(
        'view'  => array('Pimpinan', 'Admin', 'Staf'),
        'read'  => array('Pimpinan', 'Admin', 'Staf'),
    ),

    // Pengguna — hanya Admin yang boleh mengelola akun & peran
    'pengguna' => array(
        'view'   => array('Admin'),
        'create' => array('Admin'),
        'edit'   => array('Admin'),
        'delete' => array('Admin'),
    ),

);

// Jadikan tersedia sebagai config 'permissions'
$config['permissions'] = $permissions;
