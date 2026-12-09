<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        require_login();
        require_permission('pengguna', 'view', 'dashboard');
        $this->load->model('User_model');
    }

    public function index()
    {
        $keyword = $this->input->get('keyword');
        $data['daftar'] = $this->User_model->get_all($keyword);
        $data['keyword'] = $keyword;
        $this->load->view('pengguna', $data);
    }

    public function tambah()
    {
        require_permission('pengguna', 'create', 'pengguna');

        if ($this->input->post()) {
            $this->load->library('form_validation');
            $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[3]|max_length[50]|alpha_dash');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|matches[password]');
            $this->form_validation->set_rules('role', 'Peran', 'required|in_list[Pimpinan,Admin,Staf]');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
                redirect('pengguna/tambah');
                return;
            }

            if ($this->User_model->cek_username($this->input->post('username')) > 0) {
                $this->session->set_flashdata('error', 'Username sudah dipakai.');
                redirect('pengguna/tambah');
                return;
            }

            $data = array(
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role'     => $this->input->post('role'),
                'is_active'=> 1
            );

            if ($this->User_model->insert($data)) {
                $this->session->set_flashdata('success', 'Pengguna berhasil ditambahkan.');
                redirect('pengguna');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambah pengguna.');
                redirect('pengguna/tambah');
            }
            return;
        }

        $this->load->view('pengguna_form', array('mode' => 'tambah', 'user' => NULL));
    }

    public function edit($id)
    {
        require_permission('pengguna', 'edit', 'pengguna');

        $user = $this->User_model->get_by_id($id);
        if (!$user) {
            show_404();
            return;
        }

        if ($this->input->post()) {
            $this->load->library('form_validation');
            $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[3]|max_length[50]|alpha_dash');
            $this->form_validation->set_rules('role', 'Peran', 'required|in_list[Pimpinan,Admin,Staf]');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
                redirect('pengguna/edit/' . $id);
                return;
            }

            $pw = $this->input->post('password');
            if ($pw !== '' && strlen($pw) < 6) {
                $this->session->set_flashdata('error', 'Password minimal 6 karakter.');
                redirect('pengguna/edit/' . $id);
                return;
            }

            $cek = $this->User_model->cek_username($this->input->post('username'));
            if ($cek > 0 && (int) $user['id_user'] !== (int) $this->_username_id($this->input->post('username'))) {
                $this->session->set_flashdata('error', 'Username sudah dipakai pengguna lain.');
                redirect('pengguna/edit/' . $id);
                return;
            }

            $data = array(
                'username' => $this->input->post('username'),
                'role'     => $this->input->post('role'),
            );

            if ($pw !== '') {
                $data['password'] = password_hash($pw, PASSWORD_DEFAULT);
            }

            $this->User_model->update($id, $data);
            $this->session->set_flashdata('success', 'Data pengguna berhasil diperbarui.');
            redirect('pengguna');
            return;
        }

        $this->load->view('pengguna_form', array('mode' => 'edit', 'user' => $user));
    }

    public function hapus($id)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
            return;
        }
        require_permission('pengguna', 'delete', 'pengguna');

        if ((int) $id === (int) current_user_id()) {
            $this->session->set_flashdata('error', 'Tidak bisa menghapus akun sendiri.');
            redirect('pengguna');
            return;
        }

        $this->User_model->delete($id);
        $this->session->set_flashdata('success', 'Pengguna berhasil dinonaktifkan (dihapus dari daftar).');
        redirect('pengguna');
    }

    private function _username_id($username)
    {
        $this->db->where('username', $username);
        $row = $this->db->get('users')->row_array();
        return $row ? $row['id_user'] : 0;
    }
}