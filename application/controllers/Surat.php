<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Surat extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        require_login();
        require_permission('surat_masuk', 'view', 'dashboard');
        $this->load->model('Surat_model');
        $this->load->model('Kategori_model'); // Kita butuh model kategori untuk pilihan di form dropdown
    }

    public function index()
    {
        // Menangkap kata kunci pencarian (jika ada)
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
        $config['base_url'] = base_url('index.php/surat');
        $config['total_rows'] = $this->Surat_model->count_all_filtered($filter);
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

        $data['surat'] = $this->Surat_model->get_all($keyword, $per_halaman, $offset, $filter);
        $data['pagination'] = $this->pagination->create_links();
        $data['kategori'] = $this->Kategori_model->get_all(); // Mengambil daftar kategori untuk form
        $data['keyword'] = $keyword; // Mengirim balik keyword ke view agar tetap tampil di kotak pencarian
        $data['filter'] = $filter; // Supaya nilai filter tampil lagi di form

        $this->load->view('surat', $data);
    }

    /**
     * Membaca scan surat secara otomatis dengan AI (OpenRouter) lalu
     * mengembalikan kolom yang terbaca sebagai JSON untuk mengisi form.
     * Dipanggil lewat AJAX dari form tambah surat masuk.
     */
    public function baca_scan()
    {
        header('Content-Type: application/json; charset=utf-8');
        @set_time_limit(120);

        // Hanya POST + hanya yang berhak menambah surat masuk
        if (strtoupper($this->input->method()) !== 'POST') {
            echo json_encode(array('success' => FALSE, 'error' => 'Metode tidak diizinkan.'));
            exit;
        }
        require_permission('surat_masuk', 'create', 'surat');

        if (!function_exists('curl_init')) {
            echo json_encode(array('success' => FALSE, 'error' => 'Ekstensi PHP cURL belum aktif di server.'));
            exit;
        }

        // Wajib ada file gambar yang diunggah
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
        $model    = $this->config->item('ai_model', 'ai');
        $endpoint = $this->config->item('ai_endpoint', 'ai');
        $timeout  = max(10, min(25, (int) $this->config->item('ai_timeout', 'ai')));

        if (!$api_key) {
            echo json_encode(array('success' => FALSE, 'error' => 'API key AI belum dikonfigurasi di environment variable.'));
            exit;
        }

        // Validasi file: harus gambar & tidak melebihi batas
        $allowed = array('image/jpeg', 'image/png', 'image/jpg', 'image/webp');
        $finfo   = finfo_open(FILEINFO_MIME_TYPE);
        $mime    = finfo_file($finfo, $_FILES['scan']['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed, TRUE)) {
            echo json_encode(array('success' => FALSE, 'error' => 'File harus berupa gambar (JPG/PNG/WebP).'));
            exit;
        }
        if ($_FILES['scan']['size'] > $this->config->item('ai_max_image_bytes', 'ai')) {
            echo json_encode(array('success' => FALSE, 'error' => 'Ukuran gambar maksimal 8MB.'));
            exit;
        }

        // Encode gambar ke base64 untuk dikirim ke model vision
        $b64  = base64_encode(file_get_contents($_FILES['scan']['tmp_name']));
        $data_url = 'data:' . $mime . ';base64,' . $b64;

        $prompt = "Anda membaca scan/foto surat masuk sebuah kantor. Ekstrak isinya lalu kembalikan HANYA objek JSON valid (tanpa teks lain, tanpa markdown) dengan kunci: "
            . "no_surat (string), tanggal_surat (string format YYYY-MM-DD), pengirim (string), "
            . "perihal (string), ringkasan (string ringkasan pendek isi surat). "
            . "Jika sebuah info tidak ditemukan di gambar, isi nilai null. "
            . "Gunakan bahasa Indonesia sesuai isi surat.";

        // Daftar model yang dicoba bergantian (rantai cadangan)
        $models = $this->config->item('ai_models_fallback', 'ai');
        if (!is_array($models) || !$models) {
            $models = array($model);
        }
        $teks = NULL;
        $galat_terakhir = '';
        $mulai = microtime(TRUE);

        // Coba rantai model sampai 2 siklus dengan batas total waktu agar tidak kena proxy/PHP timeout
        for ($siklus = 1; $siklus <= 2 && $teks === NULL; $siklus++) {
            if ($siklus > 1) {
                if ((microtime(TRUE) - $mulai) > 35) {
                    break;
                }
                sleep(1); // jeda sebentar sebelum percobaan ulang
            }
        foreach ($models as $m) {
        if ((microtime(TRUE) - $mulai) > 45) {
            break 2;
        }
        $payload = array(
            'model'       => $m,
            'max_tokens'  => 3000,
            // Matikan mode berpikir (reasoning): model reasoning menghabiskan
            // seluruh kuota token utk berpikir shg jawaban (content) bisa NULL.
            'reasoning'   => array('enabled' => FALSE),
            'messages'    => array(
                array(
                    'role'    => 'user',
                    'content' => array(
                        array('type' => 'text', 'text' => $prompt),
                        array('type' => 'image_url', 'image_url' => array('url' => $data_url)),
                    ),
                ),
            ),
        );

        // Panggil OpenRouter lewat cURL
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_SSL_VERIFYPEER => TRUE,
            CURLOPT_POST           => TRUE,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => array(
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

        if ($response === FALSE) {
            $galat_terakhir = 'Gagal terhubung ke layanan AI: ' . $curl_err;
            continue;
        }

        $hasil = json_decode($response, TRUE);

        if ($http_code === 200 && isset($hasil['choices'][0]['message']['content'])) {
            $teks = $hasil['choices'][0]['message']['content'];
            break 2; // keluar dari foreach maupun for retry
        }

        // Gagal (mis. rate-limit 429) — catat lalu coba model berikutnya
        $galat_terakhir = isset($hasil['error']['message'])
            ? $hasil['error']['message']
            : ('Respons tidak valid (HTTP ' . $http_code . ') dari ' . $m);
        }
        } // tutup for retry

        if ($teks === NULL) {
            echo json_encode(array('success' => FALSE, 'error' => 'Semua model AI sedang tidak tersedia. ' . $galat_terakhir));
            exit;
        }

        // Ekstrak objek JSON-nya (toleran terhadap teks tambahan)
        $json = $this->_ekstrak_json($teks);

        if ($json === NULL) {
            echo json_encode(array('success' => FALSE, 'error' => 'AI berhasil menjawab tapi tidak menghasilkan data terstruktur.'));
            exit;
        }

        echo json_encode(array(
            'success' => TRUE,
            'data'    => array(
                'no_surat'     => isset($json['no_surat']) ? $json['no_surat'] : NULL,
                'tanggal_surat'=> isset($json['tanggal_surat']) ? $json['tanggal_surat'] : NULL,
                'pengirim'     => isset($json['pengirim']) ? $json['pengirim'] : NULL,
                'perihal'      => isset($json['perihal']) ? $json['perihal'] : NULL,
                'ringkasan'    => isset($json['ringkasan']) ? $json['ringkasan'] : NULL,
            ),
        ));
        exit;
    }

    /**
     * Mengekstrak objek JSON pertama dari teks (AI kadang membungkusnya
     * dengan teks atau markdown sebelum/sesudah JSON-nya).
     */
    private function _ekstrak_json($teks)
    {
        // Coba langsung
        $coba = json_decode(trim($teks), TRUE);
        if (is_array($coba)) {
            return $coba;
        }
        // Cari pola { ... } yang valid
        if (preg_match('/\{[\s\S]*\}/', $teks, $m)) {
            $coba = json_decode($m[0], TRUE);
            if (is_array($coba)) {
                return $coba;
            }
        }
        return NULL;
    }

    public function tambah()
    {
        // Proteksi: hanya peran yang berhak menambah surat masuk (Admin)
        require_permission('surat_masuk', 'create', 'surat');

        // Validasi server-side
        $this->load->library('form_validation');
        $this->form_validation->set_rules('no_surat', 'Nomor Surat', 'required|trim|max_length[50]');
        $this->form_validation->set_rules('tanggal_surat', 'Tanggal Surat', 'required');
        $this->form_validation->set_rules('tanggal_terima', 'Tanggal Terima', 'required');
        $this->form_validation->set_rules('pengirim', 'Pengirim', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('perihal', 'Perihal', 'required|trim');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required|integer');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('surat');
        }

        // Konfigurasi Upload File
        $config['upload_path']          = './uploads/';
        $config['allowed_types']        = 'pdf|jpg|jpeg|png';
        $config['max_size'] = 10240; // 10MB
        $config['encrypt_name']         = TRUE; // Mengacak nama file agar aman dan tidak bentrok

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('file_scan')) {
            $fileData = $this->upload->data();

            $data = array(
                'no_surat'       => $this->input->post('no_surat'),
                'tanggal_surat'  => $this->input->post('tanggal_surat'),
                'tanggal_terima' => $this->input->post('tanggal_terima'),
                'pengirim'       => $this->input->post('pengirim'),
                'perihal'        => $this->input->post('perihal'),
                'status'         => 'Baru', // status selanjutnya diatur otomatis oleh disposisi
                'ringkasan'      => $this->input->post('ringkasan'),
                'id_kategori'    => $this->input->post('id_kategori'),
                'file_scan'      => $fileData['file_name'] // Menyimpan nama file yang sudah diacak
            );

            $this->Surat_model->insert($data);
            $this->session->set_flashdata('success', 'Surat berhasil diarsipkan!');
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
        }

        redirect('surat');
    }

    // Menyajikan file scan melalui controller (terproteksi login) agar
    // folder uploads tidak bisa diakses publik langsung.
    public function download($id)
    {
        $surat = $this->Surat_model->get_surat_by_id($id);
        if (!$surat || empty($surat['file_scan'])) {
            show_404();
        }

        $path = './uploads/' . basename($surat['file_scan']);
        if (!is_file($path)) {
            show_404();
        }

        // Tebak tipe konten berdasarkan ekstensi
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

    public function hapus($id)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
            return;
        }

        require_permission('surat_masuk', 'delete', 'surat');

        $surat = $this->Surat_model->get_surat_by_id($id);
        if (!$surat) {
            $this->session->set_flashdata('error', 'Data surat tidak ditemukan.');
            redirect('surat');
        }

        // 🛑 PENGECEKAN RELASI: Cek apakah surat sudah didisposisi
        $this->db->where('id_surat', $id);
        $cek_disposisi = $this->db->get('disposisi')->num_rows();
        
        if ($cek_disposisi > 0) {
            $this->session->set_flashdata('error', 'Gagal menghapus! Surat ini sudah didisposisi. Hapus data disposisinya terlebih dahulu.');
            redirect('surat');
        }

        // Hapus file fisik (pakai @ biar kalau file gaada nggak error)
        if (!empty($surat['file_scan'])) {
            $path = './uploads/' . $surat['file_scan'];
            if (file_exists($path)) {
                @unlink($path);
            }
        }

        // Hapus data
        $this->Surat_model->delete($id);
        $this->session->set_flashdata('success', 'Surat dan file scan berhasil dihapus!');
        redirect('surat');
    }

    public function edit($id)
    {
        require_permission('surat_masuk', 'edit', 'surat');

        $surat_lama = $this->Surat_model->get_surat_by_id($id);
        if (!$surat_lama) {
            $this->session->set_flashdata('error', 'Data surat tidak ditemukan.');
            redirect('surat');
        }

        $is_selesai = (strcasecmp(trim($surat_lama['status']), 'Selesai') === 0);
        $is_admin   = (current_role() === 'Admin');

        // =========================================================
        // GET: tampilkan halaman
        // =========================================================
        if (!$this->input->post()) {

            // Surat Selesai + bukan admin → tolak
            if ($is_selesai && !$is_admin) {
                $this->session->set_flashdata('error', 'Surat berstatus SELESAI dan tidak dapat diedit.');
                redirect('surat');
            }

            // Surat Selesai + admin:
            //   - alasan sudah ada di session → tampilkan form edit (mode revisi)
            //   - alasan belum ada          → tampilkan halaman konfirmasi
            $alasan_session = (string) $this->session->userdata('revisi_alasan_' . $id);

            if ($is_selesai && $is_admin && $alasan_session === '') {
                $data['surat_item'] = $surat_lama;
                $this->load->view('surat_konfirmasi_revisi', $data);
                return;
            }

            $data['surat_item']            = $surat_lama;
            $data['kategori']              = $this->Kategori_model->get_all();
            $data['is_revisi']             = ($is_selesai && $is_admin);
            $data['alasan_revisi_terisi']  = $alasan_session;
            $this->load->view('surat_edit', $data);
            return;
        }

        // =========================================================
        // POST: proses update
        // =========================================================

        // Guard: surat Selesai + bukan admin → tolak
        if ($is_selesai && !$is_admin) {
            $this->session->set_flashdata('error', 'Surat berstatus SELESAI dan tidak dapat diedit.');
            redirect('surat');
        }

        // Guard: surat Selesai + admin → wajib alasan revisi
        $alasan_revisi = '';
        if ($is_selesai) {
            $alasan_revisi = trim((string) $this->session->userdata('revisi_alasan_' . $id));
            if ($alasan_revisi === '') {
                $alasan_revisi = trim($this->input->post('alasan_revisi', TRUE));
            }
            if ($alasan_revisi === '') {
                $this->session->set_flashdata('error', 'Alasan revisi wajib diisi untuk mengedit surat yang sudah SELESAI.');
                redirect('surat/edit/' . $id);
            }
        }

        // Validasi server-side
        $this->load->library('form_validation');
        $this->form_validation->set_rules('no_surat', 'Nomor Surat', 'required|trim|max_length[50]');
        $this->form_validation->set_rules('tanggal_surat', 'Tanggal Surat', 'required');
        $this->form_validation->set_rules('tanggal_terima', 'Tanggal Terima', 'required');
        $this->form_validation->set_rules('pengirim', 'Pengirim', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('perihal', 'Perihal', 'required|trim');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required|integer');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('surat/edit/' . $id);
        }

        // Data yang diupdate — STATUS TIDAK DISENTUH
        $data = array(
            'no_surat'       => $this->input->post('no_surat'),
            'tanggal_surat'  => $this->input->post('tanggal_surat'),
            'tanggal_terima' => $this->input->post('tanggal_terima'),
            'pengirim'       => $this->input->post('pengirim'),
            'perihal'        => $this->input->post('perihal'),
            'ringkasan'      => $this->input->post('ringkasan'),
            'id_kategori'    => $this->input->post('id_kategori')
        );

        // Upload file baru (kalau ada)
        if (!empty($_FILES['file_scan']['name'])) {
            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'pdf|jpg|jpeg|png';
            $config['max_size']      = 10240;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('file_scan')) {
                if ($surat_lama && !empty($surat_lama['file_scan']) && file_exists('./uploads/' . $surat_lama['file_scan'])) {
                    @unlink('./uploads/' . $surat_lama['file_scan']);
                }
                $fileData = $this->upload->data();
                $data['file_scan'] = $fileData['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('surat/edit/' . $id);
            }
        }

        // Hitung field yang berubah (buat log)
        $field_berubah = array();
        foreach ($data as $key => $val) {
            if (array_key_exists($key, $surat_lama) && (string) $surat_lama[$key] !== (string) $val) {
                $field_berubah[$key] = array(
                    'lama' => $surat_lama[$key],
                    'baru' => $val,
                );
            }
        }

        // Eksekusi update
        $this->Surat_model->update($id, $data);

        // Mode revisi (surat Selesai + admin) → insert log
        if ($is_selesai) {
            $this->db->insert('log_revisi_surat', array(
                'jenis_surat'   => 'masuk',
                'id_surat'      => (int) $id,
                'id_user'       => (int) current_user_id(),
                'aksi'          => 'edit_setelah_selesai',
                'alasan'        => $alasan_revisi,
                'field_berubah' => json_encode($field_berubah, JSON_UNESCAPED_UNICODE),
                'waktu'         => date('Y-m-d H:i:s'),
            ));
            $this->session->set_flashdata('success', 'Perubahan tersimpan. Status tetap SELESAI dan revisi tercatat di log.');
            $this->session->unset_userdata('revisi_alasan_' . $id);
        } else {
            $this->session->set_flashdata('success', 'Data surat berhasil diperbarui!');
        }

        redirect('surat');
    }

        /**
     * Step 2 dari alur revisi: admin isi alasan di halaman konfirmasi,
     * lalu simpan ke session dan redirect ke form edit.
     */
    public function edit_lanjut($id)
    {
        require_permission('surat_masuk', 'edit', 'surat');

        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
            return;
        }

        $surat = $this->Surat_model->get_surat_by_id($id);
        if (!$surat) {
            $this->session->set_flashdata('error', 'Data surat tidak ditemukan.');
            redirect('surat');
        }

        $is_selesai = (strcasecmp(trim($surat['status']), 'Selesai') === 0);
        $is_admin   = (current_role() === 'Admin');

        if ($is_selesai && !$is_admin) {
            $this->session->set_flashdata('error', 'Surat berstatus SELESAI dan tidak dapat diedit.');
            redirect('surat');
        }

        $alasan = trim($this->input->post('alasan_revisi', TRUE));
        if ($is_selesai && $alasan === '') {
            $this->session->set_flashdata('error', 'Alasan revisi wajib diisi.');
            redirect('surat/edit/' . $id);
        }

         // Simpan alasan ke session HANYA kalau surat memang Selesai (mode revisi)
        $this->session->unset_userdata('revisi_alasan_' . $id);
        if ($is_selesai) {
            $this->session->set_userdata('revisi_alasan_' . $id, $alasan);
        }

        redirect('surat/edit/' . $id);
    }

        /**
     * Menampilkan halaman riwayat/log revisi untuk sebuah surat.
     */
        public function riwayat_revisi($id)
    {
        // Hanya Admin yang boleh melihat log revisi
        if (current_role() !== 'Admin') {
            $this->session->set_flashdata('error', 'Hanya Admin yang dapat melihat log revisi.');
            redirect('surat');
        }

        $surat = $this->Surat_model->get_surat_by_id($id);
        if (!$surat) {
            $this->session->set_flashdata('error', 'Data surat tidak ditemukan.');
            redirect('surat');
        }

        // Ambil data log + nama admin yang ngedit
        $this->db->select('log_revisi_surat.*, users.username');
        $this->db->from('log_revisi_surat');
        $this->db->join('users', 'users.id_user = log_revisi_surat.id_user', 'left'); // Sesuaikan nama tabel & kolom user lu
        $this->db->where('log_revisi_surat.id_surat', $id);
        $this->db->where('log_revisi_surat.jenis_surat', 'masuk');
        $this->db->order_by('log_revisi_surat.waktu', 'DESC');
        
        $data['riwayat'] = $this->db->get()->result_array();
        $data['surat_item'] = $surat;
        
        $this->load->view('surat_riwayat_revisi', $data);
    }
}