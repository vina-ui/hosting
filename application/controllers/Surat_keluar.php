<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Surat_keluar extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        require_login();
        require_permission('surat_keluar', 'view', 'dashboard');
        $this->load->model('Surat_keluar_model');
        $this->load->model('Kategori_model'); 
    }

    public function index()
    {
        $keyword = $this->input->get('keyword');
        // Filter bertingkat: tanggal, kategori, status (param GET f_*)
        $filter = array(
            'keyword'       => $keyword,
            'id_kategori'   => $this->input->get('f_kategori'),
            'status'        => $this->input->get('f_status'),
            'tanggal_awal'  => $this->input->get('f_tgl_awal'),
            'tanggal_akhir' => $this->input->get('f_tgl_akhir'),
        );
        $per_halaman = 10;
        $halaman = max(1, (int) $this->input->get('page'));
        $offset = ($halaman - 1) * $per_halaman;

        // Siapkan pagination (pertahankan keyword di tautan halaman)
        $this->load->library('pagination');
        $config = array();
        $config['base_url'] = base_url('index.php/surat_keluar');
        $config['total_rows'] = $this->Surat_keluar_model->count_all_filtered($filter);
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

        $data['surat_keluar'] = $this->Surat_keluar_model->get_all($keyword, $per_halaman, $offset, $filter);
        $data['pagination'] = $this->pagination->create_links();
        $data['kategori'] = $this->Kategori_model->get_all(); 
        $data['keyword'] = $keyword; 
        $data['filter'] = $filter;

        $this->load->view('surat_keluar', $data);
    }

    /**
     * Membaca scan surat keluar dengan AI (OpenRouter) lalu
     * mengembalikan kolom terbaca sebagai JSON. Dipanggil AJAX dari form.
     */
    public function baca_scan()
    {
        header('Content-Type: application/json; charset=utf-8');
        @set_time_limit(120);

        if (strtoupper($this->input->method()) !== 'POST') {
            echo json_encode(array('success' => FALSE, 'error' => 'Metode tidak diizinkan.'));
            exit;
        }
        require_permission('surat_keluar', 'create', 'surat_keluar');

        if (!function_exists('curl_init')) {
            echo json_encode(array('success' => FALSE, 'error' => 'Ekstensi PHP cURL belum aktif di server.'));
            exit;
        }

        if (empty($_FILES['scan']['tmp_name'])) {
            echo json_encode(array('success' => FALSE, 'error' => 'Tidak ada gambar yang diunggah.'));
            exit;
        }

        $this->config->load('ai', TRUE);
        $api_key  = $this->config->item('openrouter_api_key', 'ai');
        if (!$api_key) {
            $api_key = getenv('OPENROUTER_API_KEY')
                ?: (isset($_ENV['OPENROUTER_API_KEY']) ? $_ENV['OPENROUTER_API_KEY'] : '')
                ?: (isset($_SERVER['OPENROUTER_API_KEY']) ? $_SERVER['OPENROUTER_API_KEY'] : '');
        }
        $endpoint = $this->config->item('ai_endpoint', 'ai');
        $timeout  = max(10, min(25, (int) $this->config->item('ai_timeout', 'ai')));
        if (!$api_key) {
            echo json_encode(array('success' => FALSE, 'error' => 'API key AI belum dikonfigurasi di environment variable.'));
            exit;
        }

        $allowed = array('image/jpeg', 'image/png', 'image/jpg', 'image/webp');
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $_FILES['scan']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed, TRUE)) {
            echo json_encode(array('success' => FALSE, 'error' => 'File harus berupa gambar (JPG/PNG/WebP).'));
            exit;
        }
        if ($_FILES['scan']['size'] > $this->config->item('ai_max_image_bytes', 'ai')) {
            echo json_encode(array('success' => FALSE, 'error' => 'Ukuran gambar maksimal 8MB.'));
            exit;
        }

        $data_url = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($_FILES['scan']['tmp_name']));

        $prompt = "Anda membaca scan/foto surat keluar sebuah kantor. Ekstrak isinya lalu kembalikan HANYA objek JSON valid "
            . "(tanpa teks lain, tanpa markdown) dengan kunci: no_surat (string), tanggal_keluar (string format YYYY-MM-DD), "
            . "tujuan (string penerima surat), perihal (string), keterangan (string ringkasan pendek). "
            . "Jika info tidak ditemukan, isi null. Gunakan bahasa Indonesia sesuai isi surat.";

        $models = $this->config->item('ai_models_fallback', 'ai');
        if (!is_array($models) || !$models) { $models = array($this->config->item('ai_model', 'ai')); }

        $teks = NULL;
        $galat_terakhir = '';
        $mulai = microtime(TRUE);

        for ($siklus = 1; $siklus <= 2 && $teks === NULL; $siklus++) {
            if ($siklus > 1) {
                if ((microtime(TRUE) - $mulai) > 35) { break; }
                sleep(1);
            }
            foreach ($models as $m) {
                if ((microtime(TRUE) - $mulai) > 45) { break 2; }
                $payload = array(
                    'model' => $m,
                    'max_tokens' => 3000,
                    // Matikan mode berpikir (reasoning): model reasoning menghabiskan
                    // seluruh kuota token utk berpikir shg jawaban (content) bisa NULL.
                    'reasoning' => array('enabled' => FALSE),
                    'messages' => array(array(
                        'role' => 'user',
                        'content' => array(
                            array('type' => 'text', 'text' => $prompt),
                            array('type' => 'image_url', 'image_url' => array('url' => $data_url)),
                        ),
                    )),
                );
                $ch = curl_init($endpoint);
                curl_setopt_array($ch, array(
                    CURLOPT_RETURNTRANSFER => TRUE,
                    CURLOPT_CONNECTTIMEOUT => 10,
                    CURLOPT_TIMEOUT => $timeout,
                    CURLOPT_SSL_VERIFYPEER => TRUE,
                    CURLOPT_POST => TRUE,
                    CURLOPT_POSTFIELDS => json_encode($payload),
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'Authorization: Bearer ' . $api_key,
                        'HTTP-Referer: ' . rtrim(base_url(), '/'),
                        'X-Title: E-Arsip Yonif 203',
                    ),
                ));
                $response = curl_exec($ch);
                $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curl_err  = curl_error($ch);
                curl_close($ch);

                if ($response === FALSE) { $galat_terakhir = 'Gagal terhubung ke layanan AI: ' . $curl_err; continue; }
                $hasil = json_decode($response, TRUE);
                if ($http_code === 200 && isset($hasil['choices'][0]['message']['content'])) {
                    $teks = $hasil['choices'][0]['message']['content'];
                    break 2;
                }
                $galat_terakhir = isset($hasil['error']['message']) ? $hasil['error']['message'] : ('Respons tidak valid (HTTP ' . $http_code . ') dari ' . $m);
            }
        }

        if ($teks === NULL) {
            echo json_encode(array('success' => FALSE, 'error' => 'Semua model AI sedang tidak tersedia. ' . $galat_terakhir));
            exit;
        }

        // Ekstrak JSON (toleran terhadap teks/markdown tambahan)
        $json = NULL;
        if (preg_match('/\{[\s\S]*\}/', $teks, $mm)) { $json = json_decode($mm[0], TRUE); }
        if ($json === NULL) { $json = json_decode(trim($teks), TRUE); }
        if (!is_array($json)) {
            echo json_encode(array('success' => FALSE, 'error' => 'AI tidak menghasilkan data terstruktur.'));
            exit;
        }

        echo json_encode(array(
            'success' => TRUE,
            'data' => array(
                'no_surat'      => isset($json['no_surat']) ? $json['no_surat'] : NULL,
                'tanggal_keluar'=> isset($json['tanggal_keluar']) ? $json['tanggal_keluar'] : NULL,
                'tujuan'        => isset($json['tujuan']) ? $json['tujuan'] : NULL,
                'perihal'       => isset($json['perihal']) ? $json['perihal'] : NULL,
                'keterangan'    => isset($json['keterangan']) ? $json['keterangan'] : NULL,
            ),
        ));
        exit;
    }

    public function tambah()
    {
        // Proteksi: hanya peran yang berhak menambah surat keluar (Admin)
        require_permission('surat_keluar', 'create', 'surat_keluar');

        // Validasi server-side
        $this->load->library('form_validation');
        $this->form_validation->set_rules('no_surat', 'Nomor Surat', 'required|trim|max_length[50]');
        $this->form_validation->set_rules('tanggal_keluar', 'Tanggal Keluar', 'required');
        $this->form_validation->set_rules('tujuan', 'Tujuan', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('perihal', 'Perihal', 'required|trim');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required|integer');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('surat_keluar');
        }

        $config['upload_path']          = './uploads/';
        $config['allowed_types']        = 'pdf|jpg|jpeg|png';
        $config['max_size']             = 5120;
        $config['encrypt_name']         = TRUE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('file_scan')) {
            $fileData = $this->upload->data();
            
            $data = array(
                'no_surat'       => $this->input->post('no_surat'),
                'tanggal_keluar' => $this->input->post('tanggal_keluar'),
                'tujuan'         => $this->input->post('tujuan'),
                'perihal'        => $this->input->post('perihal'),
                'status'         => 'Draft', // surat baru selalu disimpan sebagai Draft
                'keterangan'     => $this->input->post('keterangan'),
                'id_kategori'    => $this->input->post('id_kategori'),
                'file_scan'      => $fileData['file_name']
            );

            if ($this->Surat_keluar_model->insert($data)) {
                $this->catat_riwayat($this->db->insert_id(), 'Surat keluar dibuat', 'Data surat keluar diarsipkan.');
            }
            $this->session->set_flashdata('success', 'Surat Keluar berhasil diarsipkan!');
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
        }
        
        redirect('surat_keluar');
    }

    public function hapus($id)
    {
        // Hanya menerima POST agar tidak bisa dipicu lewat link GET
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
            return;
        }

        // Proteksi: hanya peran yang berhak menghapus surat keluar (Admin)
        require_permission('surat_keluar', 'delete', 'surat_keluar');

        $surat = $this->Surat_keluar_model->get_by_id($id);
        if ($surat && file_exists('./uploads/' . $surat['file_scan'])) {
            unlink('./uploads/' . $surat['file_scan']);
        }

        $this->Surat_keluar_model->delete($id);
        $this->session->set_flashdata('success', 'Surat Keluar dan file scan berhasil dihapus!');
        redirect('surat_keluar');
    }

    // Menyajikan file scan melalui controller (terproteksi login) agar
    // folder uploads tidak bisa diakses publik langsung.
    public function download($id)
    {
        $surat = $this->Surat_keluar_model->get_by_id($id);
        if (!$surat || empty($surat['file_scan'])) {
            show_404();
        }

        $path = './uploads/' . basename($surat['file_scan']);
        if (!is_file($path)) {
            show_404();
        }

        $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = array(
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
        );
        $content_type = isset($mime[$ext]) ? $mime[$ext] : 'application/octet-stream';

        header('Content-Type: ' . $content_type);
        header('Content-Disposition: inline; filename="' . rawurlencode(basename($surat['file_scan'])) . '"');
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }
    
    public function edit($id)
    {
        // Proteksi: hanya peran yang berhak mengubah surat keluar (Admin)
        require_permission('surat_keluar', 'edit', 'surat_keluar');

        // Mengambil data lama berdasarkan ID
        $surat_lama = $this->Surat_keluar_model->get_by_id($id);

        // Jika tombol simpan ditekan
        if ($this->input->post()) {
            // Validasi server-side
            $this->load->library('form_validation');
            $this->form_validation->set_rules('no_surat', 'Nomor Surat', 'required|trim|max_length[50]');
            $this->form_validation->set_rules('tanggal_keluar', 'Tanggal Keluar', 'required');
            $this->form_validation->set_rules('tujuan', 'Tujuan', 'required|trim|max_length[100]');
            $this->form_validation->set_rules('perihal', 'Perihal', 'required|trim');
            $this->form_validation->set_rules('status', 'Status', 'required|in_list[Draft,Terkirim]');
            $this->form_validation->set_rules('id_kategori', 'Kategori', 'required|integer');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
                redirect('surat_keluar/edit/' . $id);
            }

            $data = array(
                'no_surat'       => $this->input->post('no_surat'),
                'tanggal_keluar' => $this->input->post('tanggal_keluar'),
                'tujuan'         => $this->input->post('tujuan'),
                'perihal'        => $this->input->post('perihal'),
                'status'         => $this->input->post('status'),
                'keterangan'     => $this->input->post('keterangan'),
                'id_kategori'    => $this->input->post('id_kategori')
            );

            // Cek apakah ada file baru yang diunggah
            if (!empty($_FILES['file_scan']['name'])) {
                $config['upload_path']          = './uploads/';
                $config['allowed_types']        = 'pdf|jpg|jpeg|png';
                $config['max_size']             = 5120;
                $config['encrypt_name']         = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('file_scan')) {
                    // Hapus file lama
                    if ($surat_lama && file_exists('./uploads/' . $surat_lama['file_scan'])) {
                        unlink('./uploads/' . $surat_lama['file_scan']);
                    }
                    
                    $fileData = $this->upload->data();
                    $data['file_scan'] = $fileData['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                    redirect('surat_keluar/edit/'.$id);
                }
            }

            $this->Surat_keluar_model->update($id, $data);
            if ($surat_lama && $surat_lama['status'] !== $this->input->post('status')) {
                $this->catat_riwayat($id, 'Status diubah menjadi ' . $this->input->post('status'), 'Status diperbarui dari ' . $surat_lama['status'] . '.');
            } else {
                $this->catat_riwayat($id, 'Surat keluar diubah', 'Data surat keluar diperbarui.');
            }
            $this->session->set_flashdata('success', 'Data Surat Keluar berhasil diperbarui!');
            redirect('surat_keluar');

        } else {
            // Tampilkan form edit jika belum disubmit
            $data['surat_item'] = $surat_lama;
            $data['kategori'] = $this->Kategori_model->get_all();
            $this->load->view('surat_keluar_edit', $data);
        }
    }

    /**
     * Mencatat jejak proses surat keluar ke tabel riwayat_surat_keluar.
     */
    private function catat_riwayat($id_surat_keluar, $aksi, $catatan = null)
    {
        $this->db->insert('riwayat_surat_keluar', array(
            'id_surat_keluar' => (int) $id_surat_keluar,
            'id_user'         => current_user_id(),
            'aksi'            => $aksi,
            'catatan'         => $catatan,
            'waktu'           => date('Y-m-d H:i:s'),
        ));
    }
}