<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->model('Auth_token_model');
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->Auth_model->cek_login($username, $password);

            if ($user) {
                $this->session->set_userdata([
                    'id_user'   => $user->id_user,
                    'nama_user' => $user->nama_user,
                    'role'      => $user->role,
                    'kode_peran'=> $user->kode_peran,
                    'logged_in' => TRUE
                ]);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah');
                redirect('auth');
            }
        }
    }

    public function login_aksi() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // Cek user di database
        $user = $this->db->get_where('user', ['username' => $username])->row();

        if ($user && password_verify($password, $user->password)) {
            // Simpan session
            $data = [
                'id_user' => $user->id_user,
                'nama_user' => $user->nama_user,
                'role' => $user->role,
                'kode_peran' => $user->kode_peran,
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($data);

            // buat API token untuk user agar bisa dipakai di Postman / header
            $plain = $this->Auth_token_model->create_token($user->id_user);
            if ($plain) {
                $this->session->set_userdata('api_token', $plain);
            }

            // Arahkan ke dashboard sesuai role
            switch ($user->role) {
                case 'admin':
                    redirect('dashboard');
                    break;
                case 'dosen':
                    redirect('dashboard');
                    break;
                case 'mahasiswa':
                    redirect('dashboard');
                    break;
            }
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }

    public function lupa_password() {
    $this->form_validation->set_rules('username', 'Username', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('auth/lupa_password');
    } else {
        $username = $this->input->post('username');
        $user = $this->db->get_where('user', ['username' => $username])->row();

        if ($user) {
            // Untuk sementara: reset password langsung ke nilai default.
            // Default sementara (instruksikan user mengganti setelah login)
            $default_password = 'temppass123';
            $hash = password_hash($default_password, PASSWORD_DEFAULT);
            $this->db->where('id_user', $user->id_user)->update('user', ['password' => $hash]);

            $this->session->set_flashdata('success', 'Password telah direset ke password default sementara: <strong>' . $default_password . '</strong>. Silakan login dan segera ubah password Anda.');
            redirect('auth/lupa_password');
        } else {
            $this->session->set_flashdata('error', 'Username tidak ditemukan!');
            redirect('auth/lupa_password');
        }
    }
}

public function reset_password($token = null) {
    if (!$token) redirect('auth/lupa_password');

    $id_user = base64_decode($token);
    $user = $this->db->get_where('user', ['id_user' => $id_user])->row();

    if (!$user) {
        $this->session->set_flashdata('error', 'Token tidak valid.');
        redirect('auth/lupa_password');
    }

    $this->form_validation->set_rules('password', 'Password Baru', 'required|min_length[4]');
    $this->form_validation->set_rules('konfirmasi', 'Konfirmasi Password', 'required|matches[password]');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('auth/reset_password', ['token' => $token]);
    } else {
        $hash = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        $this->db->where('id_user', $id_user)->update('user', ['password' => $hash]);

        $this->session->set_flashdata('success', 'Password berhasil direset! Silakan login.');
        redirect('auth');
    }
}


    public function ubah_password() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        $this->form_validation->set_rules('password_lama', 'Password Lama', 'required');
        $this->form_validation->set_rules('password_baru', 'Password Baru', 'required|min_length[4]');
        $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|matches[password_baru]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/ubah_password');
        } else {
            $user_id = $this->session->userdata('id_user');
            $user = $this->db->get_where('user', ['id_user' => $user_id])->row();

            if ($user && password_verify($this->input->post('password_lama'), $user->password)) {
                $hash = password_hash($this->input->post('password_baru'), PASSWORD_DEFAULT);
                $this->db->where('id_user', $user_id)->update('user', ['password' => $hash]);
                $this->session->set_flashdata('success', 'Password berhasil diubah.');
                redirect('auth/ubah_password');
            } else {
                $this->session->set_flashdata('error', 'Password lama salah!');
                redirect('auth/ubah_password');
            }
        }
    }

}
