<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model Riwayat — mencatat jejak proses disposisi & tindak lanjut.
 */
class Riwayat_model extends CI_Model
{

    // Riwayat untuk satu disposisi (diurut dari yang terbaru)
    public function get_by_disposisi($id_disposisi)
    {
        $this->db->select('riwayat.*, users.username');
        $this->db->from('riwayat');
        $this->db->join('users', 'users.id_user = riwayat.id_user', 'left');
        $this->db->where('riwayat.id_disposisi', $id_disposisi);
        $this->db->order_by('riwayat.waktu', 'DESC');
        return $this->db->get()->result_array();
    }

    // Riwayat terbaru untuk dashboard (semua disposisi)
    public function get_terbaru($limit = 10)
    {
        $this->db->select('riwayat.*, users.username, disposisi.id_disposisi');
        $this->db->from('riwayat');
        $this->db->join('users', 'users.id_user = riwayat.id_user', 'left');
        $this->db->join('disposisi', 'disposisi.id_disposisi = riwayat.id_disposisi');
        $this->db->order_by('riwayat.waktu', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }

    public function insert($data)
    {
        return $this->db->insert('riwayat', $data);
    }

    // Catat sebuah aksi ke riwayat (helper singkat)
    public function catat($id_disposisi, $id_user, $aksi, $catatan = null)
    {
        $data = array(
            'id_disposisi' => $id_disposisi,
            'id_user'      => $id_user,
            'aksi'         => $aksi,
            'catatan'      => $catatan,
            'waktu'        => date('Y-m-d H:i:s'),
        );
        return $this->db->insert('riwayat', $data);
    }
}
