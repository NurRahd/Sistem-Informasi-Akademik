<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';

    public function __construct() {
        parent::__construct();
        $this->load->model('Dosen_model');
        $this->load->helper('api');
    }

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

    // GET: semua dosen atau 1 dosen (by nidn)
    public function index($nidn = null)
    {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }

        // Filter berdasarkan role
        if ($user->role === 'admin') {
            // Admin bisa lihat semua dosen
            if ($nidn) {
                $data = $this->db->get_where('dosen', ['nidn' => $nidn])->row();
            } else {
                $data = $this->db->get('dosen')->result();
            }
        } elseif ($user->role === 'dosen') {
            // Dosen hanya bisa lihat data diri sendiri
            $data = $this->db->get_where('dosen', ['nidn' => $user->kode_peran])->row();
        } else {
            api_response(['status' => false, 'message' => 'Unauthorized'], 403);
        }
        api_response(['status' => true, 'data' => $data], 200);
    }

    // GET: detail dosen berdasarkan NIDN
    public function detail($nidn = null)
    {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }

        if ($nidn === null) {
            echo json_encode(['status' => false, 'message' => 'NIDN tidak diberikan']);
            return;
        }

        $data = $this->db->get_where('dosen', ['nidn' => $nidn])->row();

        if ($data) {
            api_response(['status' => true, 'data' => $data], 200);
        } else {
            api_response(['status' => false, 'message' => 'Dosen tidak ditemukan'], 404);
        }
    }

    // POST: tambah dosen
    public function create() {
        // require Bearer token (admin)
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if ($user->role !== 'admin') {
            api_response(['status' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['nidn']) || !isset($input['nama'])) {
            api_response(['status' => false, 'message' => 'Data tidak lengkap (nidn dan nama wajib)'], 400);
        }

        // Cek apakah nidn sudah ada
        $cek = $this->db->get_where('dosen', ['nidn' => $input['nidn']])->row();
        if ($cek) {
            api_response(['status' => false, 'message' => 'NIDN sudah terdaftar'], 409);
        }

        $this->db->insert('dosen', $input);
        api_response(['status' => true, 'message' => 'Dosen berhasil ditambahkan'], 201);
    }

    // PUT: update dosen
    public function update($nidn = null) {
        // require Bearer token (admin)
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if ($user->role !== 'admin') {
            api_response(['status' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        if (!$nidn) $nidn = $this->uri->segment(4);

        if (!$nidn) {
            echo json_encode(['status' => false, 'message' => 'NIDN tidak diberikan']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan']);
            return;
        }

        // Cek apakah dosen ada
        $cek = $this->db->get_where('dosen', ['nidn' => $nidn])->row();
        if (!$cek) {
            api_response(['status' => false, 'message' => 'Dosen tidak ditemukan'], 404);
        }

        $this->db->where('nidn', $nidn)->update('dosen', $input);
        api_response(['status' => true, 'message' => 'Dosen berhasil diupdate'], 200);
    }

    // DELETE: hapus dosen
    public function delete($nidn = null) {
        // require Bearer token (admin)
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if ($user->role !== 'admin') {
            api_response(['status' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        if (!$nidn) $nidn = $this->uri->segment(4);

        if (!$nidn) {
            echo json_encode(['status' => false, 'message' => 'NIDN tidak diberikan']);
            return;
        }

        // Cek apakah dosen ada
        $cek = $this->db->get_where('dosen', ['nidn' => $nidn])->row();
        if (!$cek) {
            api_response(['status' => false, 'message' => 'Dosen tidak ditemukan'], 404);
        }

        $this->db->where('nidn', $nidn)->delete('dosen');
        api_response(['status' => true, 'message' => 'Dosen berhasil dihapus'], 200);
    }
}
