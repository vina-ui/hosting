<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| csrf_field()
|--------------------------------------------------------------------------
| CodeIgniter 3.1.13 (bawaan XAMPP) tidak menyertakan helper csrf_field()
| seperti pada CI 3.1.11 ke bawah / 4.x. Fungsi ini menyediakan helper
| tersebut agar form POST otomatis membawa token CSRF.
|
| Mengembalikan dua input tersembunyi: nama token + hash-nya.
*/

if (!function_exists('csrf_field')) {
    function csrf_field()
    {
        $CI =& get_instance();

        return '<input type="hidden" name="'
            . $CI->security->get_csrf_token_name()
            . '" value="'
            . $CI->security->get_csrf_hash()
            . '">';
    }
}
