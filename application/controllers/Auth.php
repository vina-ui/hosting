<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model'); // Memanggil model user
    }

    public function index()
    {
        // Jika user sudah login, langsung lempar ke dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        // Cek apakah tombol submit ditekan
        if ($this->input->post()) {
            // --- Anti brute-force: kunci login sementara setelah 5x gagal ---
            $sisa_percobaan = 5 - (int) $this->session->userdata('login_attempts');
            if ($sisa_percobaan <= 0) {
                $this->session->set_flashdata('error', 'Terlalu banyak percobaan gagal. Coba lagi dalam beberapa menit.');
                redirect('auth');
            }

            $username = $this->input->post('username');
            $password = $this->input->post('password');

            // Validasi sederhana di server
            if ($username === '' || $password === '') {
                $this->session->set_flashdata('error', 'Username dan password wajib diisi.');
                redirect('auth');
            }

            // Cek ke database
            $user = $this->User_model->cek_login($username, $password);

            if ($user) {
                // Reset penghitung gagal saat berhasil
                $this->session->unset_userdata('login_attempts');

                // Jika benar, simpan data ke Session
                $userdata = array(
                    'id_user'   => $user['id_user'],
                    'username'  => $user['username'],
                    'role'      => $user['role'],
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($userdata);

                // Pindah ke halaman dashboard
                redirect('dashboard');
            } else {
                // Tambah hitungan percobaan gagal
                $this->session->set_userdata('login_attempts', (int) $this->session->userdata('login_attempts') + 1);

                // Jika salah, kirim pesan error
                $this->session->set_flashdata('error', 'Username atau Password salah!');
                redirect('auth');
            }
        } else {
            // Tampilkan halaman login jika belum disubmit
            $this->load->view('login');
        }
    }

    public function register()
    {
        // Jika user sudah login, arahkan ke dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        if ($this->input->post()) {
            $username = trim($this->input->post('username'));
            $password = $this->input->post('password');
            $konfirmasi_password = $this->input->post('konfirmasi_password');

            // 0. Validasi input dasar di server
            if ($username === '' || $password === '' || $konfirmasi_password === '') {
                $this->session->set_flashdata('error', 'Semua kolom wajib diisi!');
                redirect('auth/register');
            }

            if (strlen($username) < 3 || strlen($username) > 50) {
                $this->session->set_flashdata('error', 'Username harus 3-50 karakter!');
                redirect('auth/register');
            }

            if (!preg_match('/^[A-Za-z0-9_.]+$/', $username)) {
                $this->session->set_flashdata('error', 'Username hanya boleh berisi huruf, angka, titik dan underscore!');
                redirect('auth/register');
            }

            if (strlen($password) < 6) {
                $this->session->set_flashdata('error', 'Password minimal 6 karakter!');
                redirect('auth/register');
            }

            // 1. Validasi: Pastikan password cocok
            if ($password !== $konfirmasi_password) {
                $this->session->set_flashdata('error', 'Password dan Konfirmasi Password tidak cocok!');
                redirect('auth/register');
            }

            // 2. Validasi: Pastikan username belum dipakai
            if ($this->User_model->cek_username($username) > 0) {
                $this->session->set_flashdata('error', 'Username sudah terdaftar, silakan gunakan yang lain!');
                redirect('auth/register');
            }

            // 3. Eksekusi Simpan Data (Role di-set 'Staf' untuk pendaftar baru)
            $data = array(
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role'     => 'Staf'
            );

            if ($this->User_model->register_user($data)) {
                $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login menggunakan akun baru Anda.');
                redirect('auth'); // Arahkan kembali ke halaman login
            } else {
                $this->session->set_flashdata('error', 'Terjadi kesalahan sistem saat mendaftar.');
                redirect('auth/register');
            }
        } else {
            // Tampilkan halaman form registrasi
            $this->load->view('register');
        }
    }

    // Fungsi Logout
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
