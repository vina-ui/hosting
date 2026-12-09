<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        require_login();
        require_permission('laporan', 'view', 'dashboard');
        $this->load->model('Surat_model');
        $this->load->model('Surat_keluar_model');
        $this->load->model('Disposisi_model');
    }

    // Menampilkan form filter laporan
    public function index()
    {
        $this->load->view('laporan');
    }

    // Memproses cetak laporan
    public function cetak()
    {
        $jenis_laporan = $this->input->post('jenis_laporan');
        $tanggal_awal  = $this->input->post('tanggal_awal');
        $tanggal_akhir = $this->input->post('tanggal_akhir');

        $data['jenis_laporan'] = $jenis_laporan;
        $data['tanggal_awal']  = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;

        switch ($jenis_laporan) {
            case 'surat_masuk':
                $data['judul'] = 'Laporan Arsip Surat Masuk';
                $data['arsip'] = $this->Surat_model->get_by_date($tanggal_awal, $tanggal_akhir);
                break;

            case 'surat_keluar':
                $data['judul'] = 'Laporan Arsip Surat Keluar';
                $data['arsip'] = $this->Surat_keluar_model->get_by_date($tanggal_awal, $tanggal_akhir);
                break;

            case 'disposisi':
                $data['judul'] = 'Laporan Disposisi Surat';
                // Disposisi dalam rentang tanggal disposal
                $this->db->select('disposisi.*, surat_masuk.no_surat, surat_masuk.pengirim, users.username AS nama_penanggung');
                $this->db->from('disposisi');
                $this->db->join('surat_masuk', 'surat_masuk.id_surat = disposisi.id_surat');
                $this->db->join('users', 'users.id_user = disposisi.id_user');
                $this->db->where('disposisi.tanggal_disposisi >=', $tanggal_awal);
                $this->db->where('disposisi.tanggal_disposisi <=', $tanggal_akhir);
                $this->db->order_by('disposisi.tanggal_disposisi', 'ASC');
                $data['arsip'] = $this->db->get()->result_array();
                break;

            case 'monitoring':
                $data['judul'] = 'Laporan Monitoring Tindak Lanjut';
                // Monitoring: semua disposisi dengan tenggat dalam rentang (atau tanpa filter ketat)
                $this->db->select('disposisi.*, surat_masuk.no_surat, surat_masuk.pengirim, users.username AS nama_penanggung');
                $this->db->from('disposisi');
                $this->db->join('surat_masuk', 'surat_masuk.id_surat = disposisi.id_surat');
                $this->db->join('users', 'users.id_user = disposisi.id_user');
                $this->db->where('disposisi.tanggal_disposisi >=', $tanggal_awal);
                $this->db->where('disposisi.tanggal_disposisi <=', $tanggal_akhir);
                $this->db->order_by('FIELD(disposisi.status,"Menunggu","Diproses","Selesai")', null, false);
                $data['arsip'] = $this->db->get()->result_array();
                break;

            default:
                $this->session->set_flashdata('error', 'Jenis laporan tidak dikenal.');
                redirect('laporan');
                return;
        }

        // Tampilkan ke halaman khusus cetak
        $this->load->view('laporan_cetak', $data);
    }
}
