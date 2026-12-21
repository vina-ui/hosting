<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Helper Hak Akses (Auth / Permission)
|--------------------------------------------------------------------------
| Fungsi-fungsi untuk mengecek login, peran, dan hak akses berdasarkan
| konfigurasi di application/config/permissions.php.
|
| Cara pakai di controller / view:
|   if (user_can('surat_masuk', 'create')) { ... }
|   if (current_role() === 'Admin') { ... }
|   if (!is_logged_in()) { ... }
*/

if (!function_exists('current_role')) {
    /**
     * Mengembalikan peran user yang sedang login, atau NULL jika belum login.
     */
    function current_role()
    {
        $CI =& get_instance();
        if ($CI->session->userdata('logged_in')) {
            return $CI->session->userdata('role');
        }
        return NULL;
    }
}

if (!function_exists('current_username')) {
    /**
     * Mengembalikan username user yang sedang login, atau NULL.
     */
    function current_username()
    {
        $CI =& get_instance();
        if ($CI->session->userdata('logged_in')) {
            return $CI->session->userdata('username');
        }
        return NULL;
    }
}

if (!function_exists('current_user_id')) {
    /**
     * Mengembalikan ID user yang sedang login, atau NULL.
     */
    function current_user_id()
    {
        $CI =& get_instance();
        if ($CI->session->userdata('logged_in')) {
            return (int) $CI->session->userdata('id_user');
        }
        return NULL;
    }
}

if (!function_exists('is_logged_in')) {
    /**
     * TRUE jika user sudah login.
     */
    function is_logged_in()
    {
        $CI =& get_instance();
        return (bool) $CI->session->userdata('logged_in');
    }
}

if (!function_exists('user_can')) {
    /**
     * Mengecek apakah peran yang sedang login punya hak atas modul+aksi tertentu.
     * Mengembalikan TRUE/FALSE. Jika belum login, selalu FALSE.
     *
     * Contoh: user_can('surat_masuk', 'create')
     */
    function user_can($modul, $aksi)
    {
        $CI =& get_instance();

        // Harus login dulu
        if (!$CI->session->userdata('logged_in')) {
            return FALSE;
        }

        // Muat konfigurasi hak akses
        $CI->config->load('permissions', TRUE);
        $permissions = $CI->config->item('permissions', 'permissions');

        if (!isset($permissions[$modul][$aksi])) {
            // Modul/aksi tidak dikenal -> tidak diizinkan (default aman)
            return FALSE;
        }

        $role = $CI->session->userdata('role');
        return in_array($role, $permissions[$modul][$aksi], TRUE);
    }
}

if (!function_exists('require_login')) {
    /**
     * Jika belum login, lempar ke halaman login. Dipanggil di constructor controller.
     */
    function require_login()
    {
        $CI =& get_instance();
        if (!$CI->session->userdata('logged_in')) {
            if ($CI->router && $CI->router->fetch_method() === 'baca_scan') {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(array('success' => FALSE, 'error' => 'Sesi login telah berakhir. Silakan muat ulang halaman dan login kembali.'));
                exit;
            }
            $CI->session->set_flashdata('error', 'Anda harus login terlebih dahulu!');
            redirect('auth');
            exit;
        }
    }
}

if (!function_exists('require_permission')) {
    /**
     * Jika peran tidak punya hak atas modul+aksi, lempar ke halaman default
     * yang aman (biasanya halaman utama modul terkait atau dashboard).
     *
     * Contoh: require_permission('surat_masuk', 'create', 'surat');
     */
    function require_permission($modul, $aksi, $fallback = 'dashboard')
    {
        if (!user_can($modul, $aksi)) {
            $CI =& get_instance();
            if ($CI->router && $CI->router->fetch_method() === 'baca_scan') {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(array('success' => FALSE, 'error' => 'Anda tidak memiliki izin untuk menggunakan fitur AI ini.'));
                exit;
            }
            // Jika memang belum login, ke halaman login; jika sudah login tapi
            // tidak berhak, cukup dialihkan (tidak menampilkan pesan error membingungkan)
            if (!is_logged_in()) {
                redirect('auth');
            } else {
                redirect($fallback);
            }
            exit;
        }
    }
}
