<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        require_login();
        require_permission('dashboard', 'view');
        $this->load->model('Disposisi_model');
        $this->load->model('Riwayat_model');
        $this->load->model('Notifikasi_model');
    }

    public function index()
    {
        // Hasilkan notifikasi pengingat tenggat & keterlambatan (sekali, anti-duplikat)
        $this->Notifikasi_model->hasilkan_pengingat_tenggat();

        // 1. Menghitung jumlah Surat Masuk & Surat Keluar
        $data['total_surat_masuk']  = $this->db->count_all('surat_masuk');
        $data['total_surat_keluar'] = $this->db->count_all('surat_keluar');

        // 2. Ringkasan disposisi & tindak lanjut (monitoring)
        $data['total_disposisi'] = $this->db->count_all('disposisi');

        // Tindak lanjut berdasar status
        $data['tl_selesai']  = $this->db->where('status', 'Selesai')->count_all_results('disposisi');
        $data['tl_menunggu'] = $this->db->where('status', 'Menunggu')->count_all_results('disposisi');

        // Terlambat: tenggat lewat & belum selesai
        $data['tl_terlambat'] = $this->db
            ->where('status !=', 'Selesai')
            ->where('tenggat IS NOT NULL', null, false)
            ->where('tenggat <', date('Y-m-d'))
            ->count_all_results('disposisi');

        // 2b. Surat masuk yang BELUM pernah didisposisi (belum ditindaklanjuti)
        $data['belum_disposisi'] = (int) $this->db->query(
            "SELECT COUNT(*) AS jml FROM surat_masuk sm
             LEFT JOIN disposisi d ON d.id_surat = sm.id_surat
             WHERE d.id_disposisi IS NULL"
        )->row()->jml;

        // 2c. Jumlah surat yang masuk / keluar pada bulan berjalan
        $bulan_ini = date('Y-m');
        $data['masuk_bulan_ini'] = (int) $this->db->query(
            "SELECT COUNT(*) AS jml FROM surat_masuk
             WHERE DATE_FORMAT(tanggal_terima, '%Y-%m') = ?", array($bulan_ini)
        )->row()->jml;
        $data['keluar_bulan_ini'] = (int) $this->db->query(
            "SELECT COUNT(*) AS jml FROM surat_keluar
             WHERE DATE_FORMAT(tanggal_keluar, '%Y-%m') = ?", array($bulan_ini)
        )->row()->jml;

        // 3. Aktivitas terbaru (riwayat proses)
        $data['aktivitas_terbaru'] = $this->Riwayat_model->get_terbaru(8);

        // 4. Notifikasi belum dibaca
        $data['notifikasi_belum'] = $this->Notifikasi_model->jumlah_belum_dibaca(current_user_id());

        // 5. 5 Surat Masuk Terbaru untuk preview tabel
        $this->db->select('surat_masuk.*, kategori.nama_kategori');
        $this->db->from('surat_masuk');
        $this->db->join('kategori', 'kategori.id_kategori = surat_masuk.id_kategori', 'left');
        $this->db->order_by('id_surat', 'DESC');
        $this->db->limit(5);
        $data['surat_terbaru'] = $this->db->get()->result_array();

        // 6. Disposisi yang belum selesai, diurutkan dari tenggat terdekat
        $data['tenggat_terdekat'] = $this->db->query(
            "SELECT d.id_disposisi, d.tenggat, d.status, sm.no_surat, sm.perihal, u.username
             FROM disposisi d
             JOIN surat_masuk sm ON sm.id_surat = d.id_surat
             JOIN users u ON u.id_user = d.id_user
             WHERE d.status != 'Selesai' AND d.tenggat IS NOT NULL
             ORDER BY d.tenggat ASC
             LIMIT 5"
        )->result_array();

        // 7. Data untuk grafik
        $data['grafik'] = $this->_data_grafik();

        // 8. Melempar data ke View
        $this->load->view('dashboard', $data);
    }

    /**
     * Menyusun semua data grafik dalam satu array (dikirim ke JavaScript sebagai JSON).
     */
    private function _data_grafik()
    {
        // ---- Tren 6 bulan terakhir (bulan berjalan + 5 bulan sebelumnya) ----
        $nama_bulan = array('', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
        $awal_bulan = strtotime(date('Y-m-01'));
        $kunci = array();
        $label = array();
        for ($i = 5; $i >= 0; $i--) {
            $t = strtotime('-' . $i . ' month', $awal_bulan);
            $kunci[] = date('Y-m', $t);
            $label[] = $nama_bulan[(int) date('n', $t)] . ' ' . date('y', $t);
        }
        $mulai = $kunci[0] . '-01';

        $masuk  = array_fill_keys($kunci, 0);
        $keluar = array_fill_keys($kunci, 0);

        $rows = $this->db->query(
            "SELECT DATE_FORMAT(tanggal_terima, '%Y-%m') AS ym, COUNT(*) AS jml
             FROM surat_masuk WHERE tanggal_terima >= ? GROUP BY ym", array($mulai)
        )->result_array();
        foreach ($rows as $r) {
            if (isset($masuk[$r['ym']])) { $masuk[$r['ym']] = (int) $r['jml']; }
        }

        $rows = $this->db->query(
            "SELECT DATE_FORMAT(tanggal_keluar, '%Y-%m') AS ym, COUNT(*) AS jml
             FROM surat_keluar WHERE tanggal_keluar >= ? GROUP BY ym", array($mulai)
        )->result_array();
        foreach ($rows as $r) {
            if (isset($keluar[$r['ym']])) { $keluar[$r['ym']] = (int) $r['jml']; }
        }

        // ---- Surat per kategori (masuk + keluar) ----
        $kat = $this->db->query(
            "SELECT k.nama_kategori,
                    (SELECT COUNT(*) FROM surat_masuk sm WHERE sm.id_kategori = k.id_kategori) AS masuk,
                    (SELECT COUNT(*) FROM surat_keluar sk WHERE sk.id_kategori = k.id_kategori) AS keluar
             FROM kategori k
             ORDER BY (
                    (SELECT COUNT(*) FROM surat_masuk sm2 WHERE sm2.id_kategori = k.id_kategori) +
                    (SELECT COUNT(*) FROM surat_keluar sk2 WHERE sk2.id_kategori = k.id_kategori)
             ) DESC, k.nama_kategori ASC
             LIMIT 8"
        )->result_array();
        $kat_label = array(); $kat_masuk = array(); $kat_keluar = array();
        foreach ($kat as $k) {
            $kat_label[]  = $k['nama_kategori'];
            $kat_masuk[]  = (int) $k['masuk'];
            $kat_keluar[] = (int) $k['keluar'];
        }

        // ---- Status surat masuk (otomatis dari disposisi) & surat keluar (Draft/Terkirim) ----
        $sm = array('Baru' => 0, 'Didisposisi' => 0, 'Diproses' => 0, 'Selesai' => 0);
        foreach ($this->db->query("SELECT status, COUNT(*) AS jml FROM surat_masuk GROUP BY status")->result_array() as $r) {
            if (isset($sm[$r['status']])) { $sm[$r['status']] = (int) $r['jml']; }
        }
        $sk = array('Draft' => 0, 'Terkirim' => 0);
        foreach ($this->db->query("SELECT status, COUNT(*) AS jml FROM surat_keluar GROUP BY status")->result_array() as $r) {
            if (isset($sk[$r['status']])) { $sk[$r['status']] = (int) $r['jml']; }
        }

        // ---- Status disposisi ----
        $disp = array('Menunggu' => 0, 'Selesai' => 0);
        foreach ($this->db->query("SELECT status, COUNT(*) AS jml FROM disposisi GROUP BY status")->result_array() as $r) {
            if (isset($disp[$r['status']])) { $disp[$r['status']] = (int) $r['jml']; }
        }

        return array(
            'tren' => array(
                'label'  => $label,
                'masuk'  => array_values($masuk),
                'keluar' => array_values($keluar),
            ),
            'disposisi' => array_values($disp),
            'kategori'  => array(
                'label'  => $kat_label,
                'masuk'  => $kat_masuk,
                'keluar' => $kat_keluar,
            ),
            'status' => array(
                'masuk'  => array_values($sm),
                'keluar' => array_values($sk),
            ),
        );
    }
}