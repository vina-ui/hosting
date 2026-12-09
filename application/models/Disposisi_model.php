<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model Disposisi — mengelola arahan pimpinan atas surat masuk.
 */
class Disposisi_model extends CI_Model
{

    public function get_all($keyword = null, $limit = null, $offset = null, $status = null)
    {
        $this->db->select('disposisi.*, surat_masuk.no_surat, surat_masuk.pengirim, surat_masuk.perihal AS perihal_surat, users.username AS nama_penanggung');
        $this->db->from('disposisi');
        $this->db->join('surat_masuk', 'surat_masuk.id_surat = disposisi.id_surat');
        $this->db->join('users', 'users.id_user = disposisi.id_user');

        $this->_terapkan_status($status);

        if ($keyword) {
            $this->db->group_start();
            $this->db->like('surat_masuk.no_surat', $keyword);
            $this->db->or_like('disposisi.instruksi', $keyword);
            $this->db->or_like('users.username', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('disposisi.id_disposisi', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result_array();
    }

    // Daftar disposisi yang ditugaskan ke satu user tertentu (untuk Staf)
    public function get_by_user($id_user, $keyword = null, $limit = null, $offset = null, $status = null)
    {
        $this->db->select('disposisi.*, surat_masuk.no_surat, surat_masuk.pengirim, surat_masuk.perihal AS perihal_surat, users.username AS nama_penanggung');
        $this->db->from('disposisi');
        $this->db->join('surat_masuk', 'surat_masuk.id_surat = disposisi.id_surat');
        $this->db->join('users', 'users.id_user = disposisi.id_user');
        $this->db->where('disposisi.id_user', $id_user);

        $this->_terapkan_status($status);

        if ($keyword) {
            $this->db->group_start();
            $this->db->like('surat_masuk.no_surat', $keyword);
            $this->db->or_like('disposisi.instruksi', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('disposisi.id_disposisi', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result_array();
    }

    // --- Penghitung untuk pagination (disesuaikan peran: semua vs staf) ---

    public function count_all_filtered($keyword = null, $status = null)
    {
        $this->db->from('disposisi');
        $this->db->join('surat_masuk', 'surat_masuk.id_surat = disposisi.id_surat');
        $this->db->join('users', 'users.id_user = disposisi.id_user');
        $this->_terapkan_status($status);
        if ($keyword) {
            $this->db->group_start();
            $this->db->like('surat_masuk.no_surat', $keyword);
            $this->db->or_like('disposisi.instruksi', $keyword);
            $this->db->or_like('users.username', $keyword);
            $this->db->group_end();
        }
        return $this->db->count_all_results();
    }

    public function count_by_user($id_user, $keyword = null, $status = null)
    {
        $this->db->from('disposisi');
        $this->db->join('surat_masuk', 'surat_masuk.id_surat = disposisi.id_surat');
        $this->db->where('disposisi.id_user', $id_user);
        $this->_terapkan_status($status);
        if ($keyword) {
            $this->db->group_start();
            $this->db->like('surat_masuk.no_surat', $keyword);
            $this->db->or_like('disposisi.instruksi', $keyword);
            $this->db->group_end();
        }
        return $this->db->count_all_results();
    }

    public function get_by_id($id)
    {
        $this->db->select('disposisi.*, surat_masuk.no_surat, surat_masuk.pengirim, surat_masuk.perihal AS perihal_surat, surat_masuk.tanggal_surat, surat_masuk.tanggal_terima, users.username AS nama_penanggung');
        $this->db->from('disposisi');
        $this->db->join('surat_masuk', 'surat_masuk.id_surat = disposisi.id_surat');
        $this->db->join('users', 'users.id_user = disposisi.id_user');
        $this->db->where('disposisi.id_disposisi', $id);
        return $this->db->get()->row_array();
    }

       public function insert($data)
    {
        $this->db->insert('disposisi', $data);
        
        // TANGKAP ID LANGSUNG SETELAH INSERT
        $id_baru = $this->db->insert_id();

        // Sinkronisasi status (ini yang tadinya bikin ID ke-reset)
        if (isset($data['id_surat'])) {
            $this->sinkron_status_surat($data['id_surat']);
        }
        
        return $id_baru; // Kembalikan ID-nya, bukan TRUE/FALSE
    }


    public function update($id, $data)
    {
        $lama = $this->db->select('id_surat')->where('id_disposisi', $id)->get('disposisi')->row_array();

        $this->db->where('id_disposisi', $id);
        $hasil = $this->db->update('disposisi', $data);

        if ($lama) {
            $this->sinkron_status_surat($lama['id_surat']);
        }
        return $hasil;
    }

    public function delete($id)
    {
        $lama = $this->db->select('id_surat')->where('id_disposisi', $id)->get('disposisi')->row_array();

        $this->db->where('id_disposisi', $id);
        $hasil = $this->db->delete('disposisi');

        if ($lama) {
            $this->sinkron_status_surat($lama['id_surat']);
        }
        return $hasil;
    }

    /**
     * Status surat masuk diturunkan otomatis dari disposisinya:
     *  - belum ada disposisi                  -> Baru
     *  - semua disposisi Selesai              -> Selesai
     *  - ada disposisi Diproses/Selesai       -> Diproses
     *  - semua disposisi masih Menunggu       -> Didisposisi
     */
    public function sinkron_status_surat($id_surat)
    {
        $rows = $this->db->select('status')->where('id_surat', $id_surat)->get('disposisi')->result_array();

        if (empty($rows)) {
            $status = 'Baru';
        } else {
            $daftar = array_column($rows, 'status');
            $jumlah_selesai = count(array_filter($daftar, function ($s) { return $s === 'Selesai'; }));

            if ($jumlah_selesai === count($daftar)) {
                $status = 'Selesai';
            } elseif (in_array('Diproses', $daftar, true) || $jumlah_selesai > 0) {
                $status = 'Diproses';
            } else {
                $status = 'Didisposisi';
            }
        }

        $this->db->where('id_surat', $id_surat);
        $this->db->update('surat_masuk', array('status' => $status));
    }

    // Cek apakah sebuah surat masuk sudah punya disposisi
    public function surat_sudah_didisposisi($id_surat)
    {
        $this->db->where('id_surat', $id_surat);
        return $this->db->get('disposisi')->num_rows();
    }

    // Terapkan filter status di level SQL (untuk monitoring)
    private function _terapkan_status($status)
    {
        if ($status === 'menunggu') {
            $this->db->where('disposisi.status', 'Menunggu');
        } elseif ($status === 'diproses') {
            $this->db->where('disposisi.status', 'Diproses');
        } elseif ($status === 'selesai') {
            $this->db->where('disposisi.status', 'Selesai');
        } elseif ($status === 'terlambat') {
            $this->db->where('disposisi.status !=', 'Selesai');
            $this->db->where('disposisi.tenggat IS NOT NULL', null, false);
            $this->db->where('disposisi.tenggat <', date('Y-m-d'));
        }
    }

    // Ringkasan monitoring: hitung dari SELURUH data (peran + keyword),
    // tanpa limit — untuk kartu ringkasan agar akurat walau tampilan dipaginasi.
    public function ringkasan($keyword = null, $role = 'Pimpinan', $id_user = null)
    {
        $dasar = function () use ($keyword, $role, $id_user) {
            $this->db->from('disposisi');
            $this->db->join('surat_masuk', 'surat_masuk.id_surat = disposisi.id_surat');
            $this->db->join('users', 'users.id_user = disposisi.id_user');
            if ($role === 'Staf') {
                $this->db->where('disposisi.id_user', $id_user);
            }
            if ($keyword) {
                $this->db->group_start();
                $this->db->like('surat_masuk.no_surat', $keyword);
                $this->db->or_like('disposisi.instruksi', $keyword);
                $this->db->group_end();
            }
        };

        // Hitung per status dengan cara hitung ulang tiap status
        $hitung = function ($kolom, $nilai = null, $terlambat = false) use ($dasar) {
            $dasar();
            if ($terlambat) {
                $this->db->where('disposisi.status !=', 'Selesai');
                $this->db->where('disposisi.tenggat IS NOT NULL', null, false);
                $this->db->where('disposisi.tenggat <', date('Y-m-d'));
            } elseif ($nilai !== null) {
                $this->db->where('disposisi.status', $nilai);
            }
            return $this->db->count_all_results();
        };

        return array(
            'total'     => $hitung('total'),
            'menunggu'  => $hitung('status', 'Menunggu'),
            'diproses'  => $hitung('status', 'Diproses'),
            'selesai'   => $hitung('status', 'Selesai'),
            'terlambat' => $hitung('status', null, true),
        );
    }
}