<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monitoring extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        require_login();
        require_permission('monitoring', 'view', 'dashboard');
        $this->load->model('Disposisi_model');
        $this->load->model('Riwayat_model');
        $this->load->model('Notifikasi_model');
    }

    // Daftar tindak lanjut — Staf hanya melihat tugasnya, Pimpinan/Admin melihat semua
    public function index()
    {
        // Hasilkan notifikasi pengingat tenggat & keterlambatan (sekali, anti-duplikat)
        $this->Notifikasi_model->hasilkan_pengingat_tenggat();

        $keyword = $this->input->get('keyword');
        $filter  = $this->input->get('filter'); // opsional: terlambat, diproses, selesai, menunggu
        $role    = current_role();
        $per_halaman = 10;
        $halaman = max(1, (int) $this->input->get('page'));
        $offset = ($halaman - 1) * $per_halaman;

        // Ringkasan: dihitung dari SELURUH data (peran + keyword), tanpa limit,
        // supaya kartu ringkasan tetap akurat walau daftar dipaginasi.
        $data['ringkasan'] = $this->Disposisi_model->ringkasan($keyword, $role, current_user_id());

        // Pagination dengan filter status (di level SQL)
        $this->load->library('pagination');
        $config = array();
        $config['base_url'] = base_url('index.php/monitoring');
        $config['total_rows'] = ($role === 'Staf')
            ? $this->Disposisi_model->count_by_user(current_user_id(), $keyword, $filter)
            : $this->Disposisi_model->count_all_filtered($keyword, $filter);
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

        // Ambil satu halaman tampilan (dengan filter status)
        if ($role === 'Staf') {
            $data['monitoring'] = $this->Disposisi_model->get_by_user(current_user_id(), $keyword, $per_halaman, $offset, $filter);
        } else {
            $data['monitoring'] = $this->Disposisi_model->get_all($keyword, $per_halaman, $offset, $filter);
        }

        $data['pagination'] = $this->pagination->create_links();
        $data['keyword'] = $keyword;
        $data['filter'] = $filter;

        $this->load->view('monitoring', $data);
    }

    // Memperbarui status tindak lanjut (oleh Staf yang ditugaskan atau Pimpinan)
    public function update_status($id)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
            return;
        }
        require_permission('monitoring', 'update_status', 'monitoring');

        $disposisi = $this->Disposisi_model->get_by_id($id);
        if (!$disposisi) {
            show_404();
            return;
        }

        // Staf hanya boleh memperbarui tugasnya sendiri
        if (current_role() === 'Staf' && (int) $disposisi['id_user'] !== (int) current_user_id()) {
            redirect('monitoring');
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[Menunggu,Selesai]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('monitoring');
            return;
        }

        $status_baru = $this->input->post('status');
        $status_lama = $disposisi['status'];

        if ($status_baru !== $status_lama) {
            $this->Disposisi_model->update($id, array('status' => $status_baru));
            $this->Riwayat_model->catat($id, current_user_id(), 'Status -> ' . $status_baru, 'Perubahan dari ' . $status_lama . '.');

            // Notifikasi ke Pimpinan/Admin saat status berubah (terutama saat selesai)
            $pesan = 'Status tindak lanjut surat ' . $disposisi['no_surat'] . ' berubah menjadi ' . $status_baru . '.';
            $penerima = array_merge(
                $this->Notifikasi_model->id_user_peran('Pimpinan'),
                $this->Notifikasi_model->id_user_peran('Admin')
            );
            // Jangan kirim notifikasi ke diri sendiri
            $penerima = array_filter($penerima, function ($uid) { return $uid !== current_user_id(); });
            if ($penerima) {
                $this->Notifikasi_model->kirim_ke($penerima, $pesan, site_url('monitoring'));
            }

            $this->session->set_flashdata('success', 'Status berhasil diperbarui menjadi ' . $status_baru . '.');
        } else {
            $this->session->set_flashdata('error', 'Status tidak berubah.');
        }

        redirect('monitoring');
    }

    // Menambah/mengubah hasil tindak lanjut (catatan perkembangan)
    public function update_hasil($id)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
            return;
        }
        require_permission('monitoring', 'update_hasil', 'monitoring');

        $disposisi = $this->Disposisi_model->get_by_id($id);
        if (!$disposisi) {
            show_404();
            return;
        }

        if (current_role() === 'Staf' && (int) $disposisi['id_user'] !== (int) current_user_id()) {
            redirect('monitoring');
            return;
        }

        $hasil = trim($this->input->post('hasil'));
        $this->Disposisi_model->update($id, array('hasil' => $hasil));
        $this->Riwayat_model->catat($id, current_user_id(), 'Hasil tindak lanjut diperbarui', $hasil ? mb_substr($hasil, 0, 200) : 'Dikosongkan.');

        $this->session->set_flashdata('success', 'Hasil tindak lanjut tersimpan.');
        redirect('monitoring');
    }
}