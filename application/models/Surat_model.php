<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Surat_model extends CI_Model
{

    // Menampilkan semua surat sekaligus memproses fitur PENCARIAN
    /**
     * Ambil daftar surat masuk dengan pencarian + filter bertingkat.
     * $filter: keyword pencarian (opsi), tanggal_awal, tanggal_akhir,
     *          id_kategori, status.
     */
    public function get_all($keyword = null, $limit = null, $offset = null, $filter = array())
    {
        $this->db->select('surat_masuk.*, kategori.nama_kategori');
        $this->db->from('surat_masuk');
        $this->db->join('kategori', 'kategori.id_kategori = surat_masuk.id_kategori');

        $this->_terapkan_filter($filter);

        // Kata kunci pencarian — dibungkus group_start/end supaya
        // kondisi OR-nya tidak bocor melewati filter (AND).
        if (!empty($filter['keyword'])) {
            $this->db->group_start();
            $this->db->like('surat_masuk.no_surat', $filter['keyword']);
            $this->db->or_like('surat_masuk.perihal', $filter['keyword']);
            $this->db->or_like('surat_masuk.pengirim', $filter['keyword']);
            $this->db->group_end();
        }

        $this->db->order_by('id_surat', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result_array();
    }

    // Hitung total surat sesuai pencarian + filter (untuk pagination)
    public function count_all_filtered($filter = array())
    {
        $this->db->from('surat_masuk');
        $this->_terapkan_filter($filter);
        if (!empty($filter['keyword'])) {
            $this->db->group_start();
            $this->db->like('no_surat', $filter['keyword']);
            $this->db->or_like('perihal', $filter['keyword']);
            $this->db->or_like('pengirim', $filter['keyword']);
            $this->db->group_end();
        }
        return $this->db->count_all_results();
    }

    // Terapkan filter bertingkat (tanggal, kategori, status)
    private function _terapkan_filter($filter)
    {
        if (!empty($filter['id_kategori'])) {
            $this->db->where('surat_masuk.id_kategori', (int) $filter['id_kategori']);
        }
        if (!empty($filter['status'])) {
            $this->db->where('surat_masuk.status', $filter['status']);
        }
        if (!empty($filter['tanggal_awal'])) {
            $this->db->where('surat_masuk.tanggal_terima >=', $filter['tanggal_awal']);
        }
        if (!empty($filter['tanggal_akhir'])) {
            $this->db->where('surat_masuk.tanggal_terima <=', $filter['tanggal_akhir']);
        }
    }

    // Menyimpan surat baru
    public function insert($data)
    {
        return $this->db->insert('surat_masuk', $data);
    }

    // Menghapus surat
    public function delete($id)
    {
        $this->db->where('id_surat', $id);
        return $this->db->delete('surat_masuk');
    }

    // Mengambil nama file scan untuk dihapus dari folder nantinya
    public function get_surat_by_id($id)
    {
        $this->db->where('id_surat', $id);
        return $this->db->get('surat_masuk')->row_array();
    }
    // Menyimpan perubahan data surat (Update)
    public function update($id, $data)
    {
        $this->db->where('id_surat', $id);
        return $this->db->update('surat_masuk', $data);
    }
    
    public function get_by_date($start, $end)
    {
        $this->db->select('surat_masuk.*, kategori.nama_kategori');
        $this->db->from('surat_masuk');
        $this->db->join('kategori', 'kategori.id_kategori = surat_masuk.id_kategori', 'left');
        $this->db->where('tanggal_terima >=', $start);
        $this->db->where('tanggal_terima <=', $end);
        $this->db->order_by('tanggal_terima', 'ASC'); // Urut dari yang terlama ke terbaru
        return $this->db->get()->result_array();
    }
}
