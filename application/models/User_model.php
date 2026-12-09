<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{

    public function cek_login($username, $password)
    {
        // Cek username DAN pastikan akun aktif (is_active = 1)
        $this->db->where('username', $username);
        $this->db->where('is_active', 1); 
        $user = $this->db->get('users')->row_array();

        if (!$user) {
            return false;
        }

        if (password_verify($password, $user['password'])) {
            return $user;
        }

        if (hash_equals(md5($password), $user['password'])) {
            $this->db->where('id_user', $user['id_user']);
            $this->db->update('users', array('password' => password_hash($password, PASSWORD_DEFAULT)));
            return $user;
        }

        return false;
    }

    public function cek_username($username)
    {
        $this->db->where('username', $username);
        return $this->db->get('users')->num_rows();
    }

    public function register_user($data)
    {
        return $this->db->insert('users', $data);
    }

    public function get_by_role($role)
    {
        $this->db->where('role', $role);
        $this->db->where('is_active', 1); // Hanya ambil user aktif
        $this->db->order_by('username', 'ASC');
        return $this->db->get('users')->result_array();
    }

    public function get_all($keyword = null)
    {
        $this->db->where('is_active', 1); // Hanya tampilkan user aktif
        if ($keyword) {
            $this->db->group_start();
            $this->db->like('username', $keyword);
            $this->db->or_like('role', $keyword);
            $this->db->group_end();
        }
        $this->db->order_by('id_user', 'ASC');
        return $this->db->get('users')->result_array();
    }

    public function get_by_id($id)
    {
        $this->db->where('id_user', (int) $id);
        return $this->db->get('users')->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id_user', (int) $id);
        return $this->db->update('users', $data);
    }

    // UBAH FUNGSI INI: Jangan DELETE, tapi set is_active = 0
    public function delete($id)
    {
        $this->db->where('id_user', (int) $id);
        return $this->db->update('users', array('is_active' => 0));
    }
}