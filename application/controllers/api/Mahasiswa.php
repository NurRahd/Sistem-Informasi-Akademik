<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';

    public function __construct() {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->helper('api');
    }

    // (API key removed) authentication is performed via Bearer token for write operations

    // cek Bearer token; return user object on success, false on failure
    private function check_bearer_token() {
        $this->load->model('Auth_token_model');
        $headers = getallheaders();
        if (isset($headers['Authorization'])) {
            $auth = $headers['Authorization'];
        } elseif (isset($headers['authorization'])) {
            $auth = $headers['authorization'];
        } else {
            $auth = null;
        }

        if ($auth && preg_match('/Bearer\s+(\S+)/', $auth, $m)) {
            $token = $m[1];
            $user = $this->Auth_token_model->verify_token($token);
            if ($user) return $user;
        }
        return false;
    }

    // GET: ambil semua data atau 1 mahasiswa berdasarkan nim
    public function index() {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }

        // Filter berdasarkan role
        if ($user->role === 'admin') {
            // Admin bisa lihat semua mahasiswa
            $nim = $this->uri->segment(4);
            if ($nim) {
                $data = $this->db->get_where('mahasiswa', ['nim' => $nim])->row();
            } else {
                $data = $this->db->get('mahasiswa')->result();
            }
        } elseif ($user->role === 'mahasiswa') {
            // Mahasiswa hanya bisa lihat data diri sendiri
            $data = $this->db->get_where('mahasiswa', ['nim' => $user->kode_peran])->row();
        } else {
            api_response(['status' => false, 'message' => 'Unauthorized'], 403);
        }

        api_response(['status' => true, 'data' => $data], 200);
    }

    public function detail($nim = null)
    {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }

        if ($nim === null) {
            echo json_encode(['status' => false, 'message' => 'NIM tidak diberikan']);
            return;
        }

        $data = $this->db->get_where('mahasiswa', ['nim' => $nim])->row();

        if ($data) {
            api_response(['status' => true, 'data' => $data], 200);
        } else {
            api_response(['status' => false, 'message' => 'Mahasiswa tidak ditemukan'], 404);
        }
    }

    // POST: tambah mahasiswa
    public function create() {
        // require Bearer token (admin)
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if ($user->role !== 'admin') {
            api_response(['status' => false, 'message' => 'Forbidden: admin only'], 403);
        }

        // Ambil JSON dari body
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['nim']) || !isset($input['nama'])) {
            api_response(['status' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        // Cek apakah NIM sudah ada
        $ada = $this->db->get_where('mahasiswa', ['nim' => $input['nim']])->row();
        if ($ada) {
            api_response(['status' => false, 'message' => 'NIM sudah terdaftar'], 409);
        }

        // Insert ke database menggunakan model (model akan sinkron ke tabel `user`)
        $res = $this->Mahasiswa_model->insert($input);
        if ($res) {
            api_response(['status' => true, 'message' => 'Mahasiswa berhasil ditambahkan'], 201);
        } else {
            api_response(['status' => false, 'message' => 'Gagal menambahkan mahasiswa'], 500);
        }
    }


    // PUT: update mahasiswa
    public function update($nim = null) {
        // require Bearer token (admin)
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if ($user->role !== 'admin') {
            api_response(['status' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        if (!$nim) $nim = $this->uri->segment(4);

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            api_response(['status' => false, 'message' => 'Data tidak ditemukan'], 400);
        }

        $res = $this->Mahasiswa_model->update($nim, $input);
        if ($res) {
            api_response(['status' => true, 'message' => 'Mahasiswa berhasil diupdate'], 200);
        } else {
            api_response(['status' => false, 'message' => 'Gagal mengupdate mahasiswa'], 500);
        }
    }

    // DELETE: hapus mahasiswa
    public function delete($nim = null) {
        // require Bearer token (admin)
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if ($user->role !== 'admin') {
            api_response(['status' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        if (!$nim) $nim = $this->uri->segment(4);

        $res = $this->Mahasiswa_model->delete($nim);
        if ($res) {
            api_response(['status' => true, 'message' => 'Mahasiswa berhasil dihapus'], 200);
        } else {
            api_response(['status' => false, 'message' => 'Gagal menghapus mahasiswa'], 500);
        }
    }
}
