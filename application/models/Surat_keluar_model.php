<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Surat_keluar_model extends CI_Model {

    /**
     * Daftar surat keluar dengan pencarian + filter bertingkat.
     * $filter: keyword, tanggal_awal, tanggal_akhir, id_kategori, status.
     */
    public function get_all($keyword = null, $limit = null, $offset = null, $filter = array())
    {
        $this->db->select('surat_keluar.*, kategori.nama_kategori');
        $this->db->from('surat_keluar');
        $this->db->join('kategori', 'kategori.id_kategori = surat_keluar.id_kategori');

        $this->_terapkan_filter($filter);

        if (!empty($filter['keyword'])) {
            $this->db->group_start();
            $this->db->like('surat_keluar.no_surat', $filter['keyword']);
            $this->db->or_like('surat_keluar.perihal', $filter['keyword']);
            $this->db->or_like('surat_keluar.tujuan', $filter['keyword']);
            $this->db->group_end();
        }

        $this->db->order_by('id_surat_keluar', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result_array();
    }

    // Hitung total surat keluar sesuai pencarian + filter (untuk pagination)
    public function count_all_filtered($filter = array())
    {
        $this->db->from('surat_keluar');
        $this->_terapkan_filter($filter);
        if (!empty($filter['keyword'])) {
            $this->db->group_start();
            $this->db->like('no_surat', $filter['keyword']);
            $this->db->or_like('perihal', $filter['keyword']);
            $this->db->or_like('tujuan', $filter['keyword']);
            $this->db->group_end();
        }
        return $this->db->count_all_results();
    }

    // Terapkan filter bertingkat (tanggal, kategori, status)
    private function _terapkan_filter($filter)
    {
        if (!empty($filter['id_kategori'])) {
            $this->db->where('surat_keluar.id_kategori', (int) $filter['id_kategori']);
        }
        if (!empty($filter['status'])) {
            $this->db->where('surat_keluar.status', $filter['status']);
        }
        if (!empty($filter['tanggal_awal'])) {
            $this->db->where('surat_keluar.tanggal_keluar >=', $filter['tanggal_awal']);
        }
        if (!empty($filter['tanggal_akhir'])) {
            $this->db->where('surat_keluar.tanggal_keluar <=', $filter['tanggal_akhir']);
        }
    }

    public function insert($data)
    {
        return $this->db->insert('surat_keluar', $data);
    }

    public function delete($id)
    {
        $this->db->where('id_surat_keluar', $id);
        return $this->db->delete('surat_keluar');
    }

    public function get_by_id($id)
    {
        $this->db->where('id_surat_keluar', $id);
        return $this->db->get('surat_keluar')->row_array();
    }

    public function update($id, $data)
    {
        $this->db->where('id_surat_keluar', $id);
        return $this->db->update('surat_keluar', $data);
    }
    
    public function get_by_date($start, $end)
    {
        $this->db->select('surat_keluar.*, kategori.nama_kategori');
        $this->db->from('surat_keluar');
        $this->db->join('kategori', 'kategori.id_kategori = surat_keluar.id_kategori', 'left');
        $this->db->where('tanggal_keluar >=', $start);
        $this->db->where('tanggal_keluar <=', $end);
        $this->db->order_by('tanggal_keluar', 'ASC');
        return $this->db->get()->result_array();
    }
}