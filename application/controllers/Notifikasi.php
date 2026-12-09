<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Notifikasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        require_login();
        require_permission('notifikasi', 'view', 'dashboard');
        $this->load->model('Notifikasi_model');
    }

    // Daftar notifikasi milik user yang sedang login
    public function index()
    {
        $data['daftar'] = $this->Notifikasi_model->get_by_user(current_user_id());
        $data['belum_dibaca'] = $this->Notifikasi_model->jumlah_belum_dibaca(current_user_id());
        $this->load->view('notifikasi', $data);
    }

    // Tandai semua notifikasi sudah dibaca
    public function tandai_semua()
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
            return;
        }
        require_permission('notifikasi', 'read', 'notifikasi');
        $this->Notifikasi_model->tandai_dibaca(current_user_id());
        $this->session->set_flashdata('success', 'Semua notifikasi ditandai sudah dibaca.');
        redirect('notifikasi');
    }

    /**
     * Menandai SATU notifikasi sudah dibaca, lalu mengarahkan ke tujuannya.
     * Dipanggil saat user menekan "Lihat" pada sebuah notifikasi.
     * Hanya notifikasi milik user sendiri yang bisa ditandai.
     */
    public function baca($id)
    {
        require_permission('notifikasi', 'read', 'notifikasi');

        // Cari notifikasi milik user yang sedang login
        $this->db->where('id_notifikasi', (int) $id);
        $this->db->where('id_user', current_user_id());
        $notif = $this->db->get('notifikasi')->row_array();

        if ($notif) {
            // Tandai sudah dibaca
            $this->db->where('id_notifikasi', (int) $id);
            $this->db->update('notifikasi', array('dibaca' => 1));

            // Tuju ke tautan aslinya; jika tidak ada, kembali ke daftar notifikasi
            redirect(!empty($notif['tautan']) ? $notif['tautan'] : 'notifikasi');
            return;
        }

        redirect('notifikasi');
    }
}
