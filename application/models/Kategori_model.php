<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori_model extends CI_Model
{

    // Menampilkan semua data kategori (dengan pagination opsional)
    public function get_all($limit = null, $offset = null)
    {
        // Mengurutkan dari yang terbaru ditambahkan
        $this->db->order_by('id_kategori', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get('kategori')->result_array();
    }

    // Jumlah total kategori (untuk pagination)
    public function count_kategori()
    {
        return $this->db->count_all('kategori');
    }

    // Menyimpan kategori baru
    public function insert($data)
    {
        return $this->db->insert('kategori', $data);
    }

    // Menghapus kategori berdasarkan ID
    public function delete($id)
    {
        $this->db->where('id_kategori', $id);
        return $this->db->delete('kategori');
    }

    // Mengambil 1 data kategori berdasarkan ID (untuk form edit)
    public function get_by_id($id)
    {
        $this->db->where('id_kategori', $id);
        return $this->db->get('kategori')->row_array();
    }

    // Menyimpan perubahan data (Update)
    public function update($id, $data)
    {
        $this->db->where('id_kategori', $id);
        return $this->db->update('kategori', $data);
    }
}
