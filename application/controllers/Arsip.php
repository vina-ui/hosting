<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Arsip extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        require_login();
        require_permission('arsip', 'view', 'dashboard');
        $this->load->model('Surat_model');
        $this->load->model('Surat_keluar_model');
        $this->load->model('Disposisi_model');
    }

    // Arsip gabungan: tabel Surat Masuk dan tabel Surat Keluar masing-masing
    // punya pagination SENDIRI (page_masuk / page_keluar), jadi keduanya selalu tampil.
    public function index()
    {
        $keyword = $this->input->get('keyword');
        $jenis   = $this->input->get('jenis'); // masuk | keluar | (semua)
        $per_halaman = 10;
        $hal_masuk   = max(1, (int) $this->input->get('page_masuk'));
        $hal_keluar  = max(1, (int) $this->input->get('page_keluar'));

        $filter = array('keyword' => $keyword);
        $tampil_masuk  = ($jenis !== 'keluar');
        $tampil_keluar = ($jenis !== 'masuk');

        $jumlah_masuk  = $tampil_masuk  ? $this->Surat_model->count_all_filtered($filter) : 0;
        $jumlah_keluar = $tampil_keluar ? $this->Surat_keluar_model->count_all_filtered($filter) : 0;

        $data['keyword'] = $keyword;
        $data['jenis'] = $jenis;
        $data['jumlah_masuk']  = $jumlah_masuk;
        $data['jumlah_keluar'] = $jumlah_keluar;
        $data['total'] = $jumlah_masuk + $jumlah_keluar;

        $data['masuk'] = $tampil_masuk
            ? $this->Surat_model->get_all($keyword, $per_halaman, ($hal_masuk - 1) * $per_halaman, $filter)
            : array();
        $data['keluar'] = $tampil_keluar
            ? $this->Surat_keluar_model->get_all($keyword, $per_halaman, ($hal_keluar - 1) * $per_halaman, $filter)
            : array();

        $data['pagination_masuk']  = $this->_buat_pagination($jumlah_masuk, $per_halaman, 'page_masuk');
        $data['pagination_keluar'] = $this->_buat_pagination($jumlah_keluar, $per_halaman, 'page_keluar');

        $this->load->view('arsip', $data);
    }

    // Membuat tautan halaman untuk satu tabel (segmen GET berbeda per tabel).
    private function _buat_pagination($total, $per_halaman, $segmen)
    {
        $this->load->library('pagination');
        $config = array();
        $config['base_url'] = base_url('index.php/arsip');
        $config['total_rows'] = $total;
        $config['per_page'] = $per_halaman;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = $segmen;
        $config['reuse_query_string'] = TRUE;
        $config['use_page_numbers'] = TRUE;
        $config['first_link'] = '« Awal';
        $config['last_link'] = 'Akhir »';
        $config['prev_link'] = '‹ Sebelumnya';
        $config['next_link'] = 'Berikutnya ›';
        $config['full_tag_open'] = '<div class="flex gap-1 mt-4 flex-wrap pagination">';
        $config['full_tag_close'] = '</div>';
        $config['cur_tag_open'] = '<span class="bg-green-700 text-white px-3 py-1 rounded font-bold">';
        $config['cur_tag_close'] = '</span>';
        // Kelas tombol diberikan lewat 'attributes' (BUKAN lewat num_tag_open),
        // supaya tautan halaman tidak rusak.
        $config['attributes'] = array('class' => 'px-3 py-1 border rounded bg-white hover:bg-gray-100');
        $this->pagination->initialize($config);
        return $this->pagination->create_links();
    }

    // Detail satu arsip surat (masuk atau keluar) + info disposisinya jika ada
    public function detail($jenis, $id)
    {
        if ($jenis === 'masuk') {
            $data['surat'] = $this->Surat_model->get_surat_by_id((int) $id);
            $data['jenis'] = 'masuk';
            $data['disposisi'] = null;
            if ($data['surat']) {
                // Cari disposisi terkait surat ini (jika ada)
                $this->db->where('id_surat', (int) $id);
                $row = $this->db->get('disposisi')->row_array();
                if ($row) {
                    $data['disposisi'] = $this->Disposisi_model->get_by_id($row['id_disposisi']);
                }
            }
        } elseif ($jenis === 'keluar') {
            $data['surat'] = $this->Surat_keluar_model->get_by_id((int) $id);
            $data['jenis'] = 'keluar';
            $data['disposisi'] = null;

            // Riwayat proses surat keluar
            $this->db->select('riwayat_surat_keluar.*, users.username');
            $this->db->from('riwayat_surat_keluar');
            $this->db->join('users', 'users.id_user = riwayat_surat_keluar.id_user', 'left');
            $this->db->where('riwayat_surat_keluar.id_surat_keluar', (int) $id);
            $this->db->order_by('riwayat_surat_keluar.waktu', 'DESC');
            $data['riwayat'] = $this->db->get()->result_array();
        } else {
            show_404();
            return;
        }

        if (!$data['surat']) {
            show_404();
            return;
        }

        $this->load->view('arsip_detail', $data);
    }
}