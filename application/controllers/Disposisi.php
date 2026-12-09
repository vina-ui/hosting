<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Disposisi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        require_login();
        require_permission('disposisi', 'view', 'dashboard');
        $this->load->model('Disposisi_model');
        $this->load->model('Riwayat_model');
        $this->load->model('Notifikasi_model');
        $this->load->model('Surat_model');
        $this->load->model('User_model');
    }

    // Daftar semua disposisi (Staf hanya melihat tugasnya sendiri)
    public function index()
    {
        $keyword = $this->input->get('keyword');
        $role = current_role();
        $per_halaman = 10;
        $halaman = max(1, (int) $this->input->get('page'));
        $offset = ($halaman - 1) * $per_halaman;

        // Pagination (pertahankan keyword di tautan halaman)
        $this->load->library('pagination');
        $config = array();
        $config['base_url'] = base_url('index.php/disposisi');
        $config['total_rows'] = ($role === 'Staf')
            ? $this->Disposisi_model->count_by_user(current_user_id(), $keyword)
            : $this->Disposisi_model->count_all_filtered($keyword);
        $config['per_page'] = $per_halaman;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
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
        $config['num_tag_open'] = '<a class="px-3 py-1 border rounded bg-white hover:bg-gray-100" href="';
        $config['num_tag_close'] = '</a>';
        $this->pagination->initialize($config);

        if ($role === 'Staf') {
            $data['disposisi'] = $this->Disposisi_model->get_by_user(current_user_id(), $keyword, $per_halaman, $offset);
        } else {
            $data['disposisi'] = $this->Disposisi_model->get_all($keyword, $per_halaman, $offset);
        }
        $data['pagination'] = $this->pagination->create_links();
        $data['keyword'] = $keyword;

        $this->load->view('disposisi', $data);
    }

    // Halaman detail satu disposisi + riwayatnya
    public function detail($id)
    {
        $data['disposisi'] = $this->Disposisi_model->get_by_id($id);
        if (!$data['disposisi']) {
            show_404();
            return;
        }
        $data['riwayat'] = $this->Riwayat_model->get_by_disposisi($id);

        // Staf hanya boleh lihat disposisi miliknya sendiri
        if (current_role() === 'Staf' && (int) $data['disposisi']['id_user'] !== (int) current_user_id()) {
            redirect('disposisi');
            return;
        }

        $this->load->view('disposisi_detail', $data);
    }

    // Membuat disposisi baru
    public function tambah($id_surat = null)
    {
        require_permission('disposisi', 'create', 'disposisi');

        $data['surat_list'] = $this->Surat_model->get_all();
        $data['staf_list']  = $this->User_model->get_by_role('Staf');
        $data['surat_terpilih'] = $id_surat;

        // Jika form disubmit
        if ($this->input->post()) {
            $this->load->library('form_validation');
            $this->form_validation->set_rules('id_surat', 'Surat Masuk', 'required|integer');
            $this->form_validation->set_rules('instruksi', 'Instruksi', 'required|trim');
            $this->form_validation->set_rules('id_user', 'Penanggung Jawab', 'required|integer');
            $this->form_validation->set_rules('tanggal_disposisi', 'Tanggal Disposisi', 'required');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
                redirect('disposisi/tambah/' . ($id_surat ? $id_surat : ''));
                return;
            }

            // Cek surat belum punya disposisi
            $id_surat_post = (int) $this->input->post('id_surat');
            if ($this->Disposisi_model->surat_sudah_didisposisi($id_surat_post) > 0) {
                $this->session->set_flashdata('error', 'Surat ini sudah pernah didisposisi sebelumnya.');
                redirect('disposisi');
                return;
            }

            $data_insert = array(
                'id_surat'          => $id_surat_post,
                'instruksi'         => $this->input->post('instruksi'),
                'id_user'           => (int) $this->input->post('id_user'),
                'tenggat'           => $this->input->post('tenggat') ?: null,
                'tanggal_disposisi' => $this->input->post('tanggal_disposisi'),
                'status'            => 'Menunggu',
            );

            // --- TANGKAP ID LANGSUNG DARI MODEL ---
            $id_disposisi = $this->Disposisi_model->insert($data_insert);

            if ($id_disposisi) {
                // Jika ID ada (berhasil), lanjut ke riwayat & notifikasi
                $this->Riwayat_model->catat($id_disposisi, current_user_id(), 'Disposisi dibuat', 'Arahkan ke staf penanggung jawab.');

                $surat = $this->Surat_model->get_surat_by_id($id_surat_post);
                $pesan = 'Anda mendapat disposisi baru untuk surat nomor ' . ($surat ? $surat['no_surat'] : '') . '.';
                $this->Notifikasi_model->kirim_ke(
                    array((int) $this->input->post('id_user')),
                    $pesan,
                    site_url('disposisi/detail/' . $id_disposisi)
                );

                $this->session->set_flashdata('success', 'Disposisi berhasil dibuat dan staf sudah diberi notifikasi.');
                redirect('disposisi/detail/' . $id_disposisi);
            } else {
                // Jika ID 0/kosong
                $error_db = $this->db->error();
                die('Gagal dapet ID (0). Pesan Error Database: ' . $error_db['message']);
            }
            return;
        }

        $this->load->view('disposisi_form', $data);
    }

    // Mengubah instruksi/tenggat disposisi
    public function edit($id)
    {
        require_permission('disposisi', 'edit', 'disposisi');

        $data['disposisi'] = $this->Disposisi_model->get_by_id($id);
        if (!$data['disposisi']) {
            show_404();
            return;
        }
        $data['staf_list'] = $this->User_model->get_by_role('Staf');

        if ($this->input->post()) {
            $this->load->library('form_validation');
            $this->form_validation->set_rules('instruksi', 'Instruksi', 'required|trim');
            $this->form_validation->set_rules('id_user', 'Penanggung Jawab', 'required|integer');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
                redirect('disposisi/edit/' . $id);
                return;
            }

            $update = array(
                'instruksi' => $this->input->post('instruksi'),
                'id_user'   => (int) $this->input->post('id_user'),
                'tenggat'   => $this->input->post('tenggat') ?: null,
            );

            $this->Disposisi_model->update($id, $update);
            $this->Riwayat_model->catat($id, current_user_id(), 'Disposisi diubah', 'Instruksi/penanggung jawab diperbarui.');

            $this->session->set_flashdata('success', 'Disposisi berhasil diperbarui.');
            redirect('disposisi/detail/' . $id);
            return;
        }

        $this->load->view('disposisi_edit', $data);
    }

    // Membatalkan/menghapus disposisi
    public function hapus($id)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
            return;
        }
        require_permission('disposisi', 'edit', 'disposisi');

        $this->Disposisi_model->delete($id); // riwayat ikut terhapus (CASCADE)
        $this->session->set_flashdata('success', 'Disposisi berhasil dihapus.');
        redirect('disposisi');
    }
}