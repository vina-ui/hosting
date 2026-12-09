<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        require_login();
        require_permission('kategori', 'view', 'dashboard');
        $this->load->model('Kategori_model');
    }

    // Halaman utama: Menampilkan daftar kategori
    public function index()
    {
        $per_halaman = 10;
        $halaman = max(1, (int) $this->input->get('page'));
        $offset = ($halaman - 1) * $per_halaman;

        $this->load->library('pagination');
        $config = array();
        $config['base_url'] = base_url('index.php/kategori');
        $config['total_rows'] = $this->Kategori_model->count_kategori();
        $config['per_page'] = $per_halaman;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['use_page_numbers'] = TRUE;
        $config['first_link'] = '« Awal';
        $config['last_link'] = 'Akhir »';
        $config['prev_link'] = '‹ Sebelumnya';
        $config['next_link'] = 'Berikutnya ›';
        $config['full_tag_open'] = '<div class="flex gap-1 mt-4 flex-wrap pagination">';
        $config['full_tag_close'] = '</div>';
        $config['cur_tag_open'] = '<span class="bg-green-700 text-white px-3 py-1 rounded font-bold">';
        $config['cur_tag_close'] = '</span>';
        $config['num_tag_open'] = '<a class="px-3 py-1 border rounded bg-white hover:bg-gray-100" href="';
        $config['num_tag_close'] = '</a>';
        $this->pagination->initialize($config);

        $data['kategori'] = $this->Kategori_model->get_all($per_halaman, $offset);
        $data['pagination'] = $this->pagination->create_links();
        $this->load->view('kategori', $data);
    }

    // Fungsi untuk menambah kategori baru
    public function tambah()
    {
        // Proteksi: hanya peran yang berhak menambah (Admin)
        require_permission('kategori', 'create', 'kategori');

        // Validasi server-side
        $this->load->library('form_validation');
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim|max_length[100]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('kategori');
        }

        $nama_kategori = $this->input->post('nama_kategori');

        if ($nama_kategori) {
            $data = array('nama_kategori' => $nama_kategori);
            $this->Kategori_model->insert($data);
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan!');
        }
        redirect('kategori');
    }

    // Fungsi untuk menghapus kategori
    public function hapus($id)
    {
        // Hanya menerima POST agar tidak bisa dipicu lewat link GET
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
            return;
        }

        // Proteksi: hanya peran yang berhak menghapus (Admin)
        require_permission('kategori', 'delete', 'kategori');

        // --- Cek dulu: apakah kategori masih dipakai surat? ---
        $kategori = $this->Kategori_model->get_by_id($id);
        if (!$kategori) {
            $this->session->set_flashdata('error', 'Kategori tidak ditemukan.');
            redirect('kategori');
            return;
        }

        $jml_masuk  = $this->db->where('id_kategori', $id)->count_all_results('surat_masuk');
        $jml_keluar = $this->db->where('id_kategori', $id)->count_all_results('surat_keluar');

        if ($jml_masuk > 0 || $jml_keluar > 0) {
            // PENOLAKAN + keterangan jumlah surat + panduan cara menghapusnya
            $penyebab = array();
            if ($jml_masuk > 0) {
                $penyebab[] = $jml_masuk . ' arsip surat masuk';
            }
            if ($jml_keluar > 0) {
                $penyebab[] = $jml_keluar . ' arsip surat keluar';
            }

            $pesan = 'Penghapusan kategori "' . $kategori['nama_kategori'] . '" ditolak karena masih dipakai oleh '
                . implode(' dan ', $penyebab) . '. '
                . 'Jika tetap ingin menghapusnya, buka menu Surat Masuk atau Surat Keluar, lalu hapus arsip tersebut '
                . '(atau ubah kategorinya ke kategori lain lewat tombol Edit). '
                . 'Setelah tidak ada lagi arsip yang memakai kategori ini, kategori bisa dihapus kembali.';

            $this->session->set_flashdata('error', $pesan);
            redirect('kategori');
            return;
        }

        // Lapis pengaman terakhir: jika ada race condition, jangan tampilkan
        // halaman error database yang membingungkan — tangkap sebagai pesan biasa.
        $this->db->db_debug = FALSE;
        $berhasil = $this->Kategori_model->delete($id);
        $this->db->db_debug = (ENVIRONMENT !== 'production');

        if ($berhasil) {
            $this->session->set_flashdata('success', 'Kategori berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Kategori gagal dihapus. Kemungkinan kategori ini masih dipakai arsip surat — periksa menu Surat Masuk / Surat Keluar lebih dulu.');
        }
        redirect('kategori');
    }
    // Fungsi untuk menampilkan form edit dan memproses perubahannya
    public function edit($id)
    {
        // Proteksi: hanya peran yang berhak mengubah (Admin)
        require_permission('kategori', 'edit', 'kategori');

        // Jika tombol simpan pada form edit ditekan
        if ($this->input->post()) {
            // Validasi server-side
            $this->load->library('form_validation');
            $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim|max_length[100]');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
                redirect('kategori/edit/' . $id);
            }

            $data = array('nama_kategori' => $this->input->post('nama_kategori'));
            $this->Kategori_model->update($id, $data);

            $this->session->set_flashdata('success', 'Data kategori berhasil diperbarui!');
            redirect('kategori');
        } else {
            // Jika belum ditekan, tampilkan halaman form edit beserta data lamanya
            $data['kategori_item'] = $this->Kategori_model->get_by_id($id);
            $this->load->view('kategori_edit', $data);
        }
    }
}
