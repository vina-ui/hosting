<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model Notifikasi — pemberitahuan in-app per pengguna.
 */
class Notifikasi_model extends CI_Model
{

    // Notifikasi untuk satu user (terbaru dulu)
    public function get_by_user($id_user, $limit = 50)
    {
        $this->db->where('id_user', $id_user);
        $this->db->order_by('waktu', 'DESC');
        $this->db->order_by('id_notifikasi', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('notifikasi')->result_array();
    }

    // Jumlah notifikasi yang belum dibaca untuk satu user
    public function jumlah_belum_dibaca($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->where('dibaca', 0);
        return $this->db->get('notifikasi')->num_rows();
    }

    // Tandai semua notifikasi user sudah dibaca
    public function tandai_dibaca($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->where('dibaca', 0);
        return $this->db->update('notifikasi', array('dibaca' => 1));
    }

    // Buat notifikasi baru
    public function insert($data)
    {
        if (!isset($data['waktu'])) {
            $data['waktu'] = date('Y-m-d H:i:s');
        }
        return $this->db->insert('notifikasi', $data);
    }

    // Helper: kirim notifikasi ke banyak user sekaligus
    public function kirim_ke($id_users, $pesan, $tautan = null)
    {
        foreach ((array) $id_users as $uid) {
            $this->insert(array(
                'id_user' => $uid,
                'pesan'   => $pesan,
                'tautan'  => $tautan,
            ));
        }
    }

    // Ambil semua ID user dengan peran tertentu (mis. semua Staf / semua Pimpinan)
    public function id_user_peran($peran)
    {
        $this->db->where('role', $peran);
        $q = $this->db->get('users')->result_array();
        return array_map(function ($u) { return $u['id_user']; }, $q);
    }

    /**
     * Notifikasi pengingat tenggat & peringatan keterlambatan (otomatis).
     * Dijalankan saat halaman dimuat. Aman dari duplikat: untuk satu disposisi
     * + jenis notifikasi, hanya dikirim sekali.
     */
    public function hasilkan_pengingat_tenggat()
    {
        $hari_ini = date('Y-m-d');
        $batas    = date('Y-m-d', strtotime('+3 days')); // ingatkan H-3

        $this->db->select('disposisi.id_disposisi, disposisi.id_user, disposisi.tenggat, surat_masuk.no_surat');
        $this->db->from('disposisi');
        $this->db->join('surat_masuk', 'surat_masuk.id_surat = disposisi.id_surat');
        $this->db->where('disposisi.status !=', 'Selesai');
        $this->db->where('disposisi.tenggat IS NOT NULL', null, false);
        $this->db->where('disposisi.tenggat <=', $batas);
        $rows = $this->db->get()->result_array();

        foreach ($rows as $d) {
            $terlambat = ($d['tenggat'] < $hari_ini);
            $kunci     = $terlambat ? 'terlambat' : 'mendekati tenggat';
            $tautan    = site_url('disposisi/detail/' . $d['id_disposisi']);

            // Cegah duplikat: sudah pernah kirim notifikasi jenis ini utk disposisi ini?
            $this->db->from('notifikasi');
            $this->db->where('tautan', $tautan);
            $this->db->like('pesan', $kunci);
            if ($this->db->count_all_results() > 0) {
                continue;
            }

            // Penerima: staf yang ditugaskan; jika terlambat, tambah Pimpinan & Admin
            $penerima = array((int) $d['id_user']);
            if ($terlambat) {
                $penerima = array_merge($penerima, $this->id_user_peran('Pimpinan'), $this->id_user_peran('Admin'));
            }
            $penerima = array_unique(array_filter($penerima));

            $ts = strtotime($d['tenggat']);
            $bulan_id = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
            $tgl = date('j', $ts) . ' ' . $bulan_id[(int) date('n', $ts)] . ' ' . date('Y', $ts);
            $pesan = $terlambat
                ? 'PERINGATAN: tugas surat ' . $d['no_surat'] . ' terlambat (tenggat ' . $tgl . ').'
                : 'Pengingat: tugas surat ' . $d['no_surat'] . ' mendekati tenggat ' . $tgl . '.';

            foreach ($penerima as $uid) {
                $this->insert(array('id_user' => $uid, 'pesan' => $pesan, 'tautan' => $tautan));
            }
        }
    }
}
