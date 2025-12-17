<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';

    public function __construct() {
        parent::__construct();
        $this->load->model(['Jadwal_model', 'Mata_kuliah_model', 'Ruangan_model', 'Dosen_model']);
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

    public function index() {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }

        // Filter jadwal berdasarkan role user
        if ($user->role === 'admin') {
            $data = $this->Jadwal_model->get_all_for_admin();
        } elseif ($user->role === 'dosen') {
            $data = $this->Jadwal_model->get_for_dosen($user->kode_peran);
        } elseif ($user->role === 'mahasiswa') {
            $data = $this->Jadwal_model->get_all_for_mahasiswa();
        } else {
            api_response(['status' => false, 'message' => 'Unauthorized role'], 403);
        }

        api_response(['status' => true, 'data' => $data], 200);
    }

    public function detail($id = null) {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }

        if ($id === null) {
            echo json_encode(['status' => false, 'message' => 'ID jadwal tidak diberikan']);
            return;
        }

        $data = $this->Jadwal_model->get_by_id($id);
        if ($data) {
            api_response(['status' => true, 'data' => $data], 200);
        } else {
            api_response(['status' => false, 'message' => 'Jadwal tidak ditemukan'], 404);
        }
    }

    public function create() {
        // require Bearer token (admin only)
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if ($user->role !== 'admin') {
            api_response(['status' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        $input = json_decode(file_get_contents('php://input'), true);

        $required = ['nama_kelas', 'id_mata_kuliah', 'id_ruangan', 'nidn', 'hari', 'jam_mulai', 'jam_selesai'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                api_response(['status' => false, 'message' => "Field {$field} wajib diisi"], 400);
                    return;
            }
        }

        if (!$this->Mata_kuliah_model->get_by_id($input['id_mata_kuliah'])) {
            api_response(['status' => false, 'message' => 'Mata kuliah tidak ditemukan'], 404);
            return;
        }

        if (!$this->Ruangan_model->get_by_id($input['id_ruangan'])) {
            api_response(['status' => false, 'message' => 'Ruangan tidak ditemukan'], 404);
            return;
        }

        if (!$this->Dosen_model->get_by_nidn($input['nidn'])) {
            api_response(['status' => false, 'message' => 'Dosen tidak ditemukan'], 404);
            return;
        }

        $payload = [
            'nama_kelas' => $input['nama_kelas'],
            'id_mata_kuliah' => $input['id_mata_kuliah'],
            'id_ruangan' => $input['id_ruangan'],
            'nidn' => $input['nidn'],
            'hari' => $input['hari'],
            'jam_mulai' => $input['jam_mulai'],
            'jam_selesai' => $input['jam_selesai'],
        ];

        $this->Jadwal_model->insert($payload);
        api_response(['status' => true, 'message' => 'Jadwal berhasil ditambahkan'], 201);
    }

    public function update($id = null) {
        // require Bearer token (admin)
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if ($user->role !== 'admin') {
            api_response(['status' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        if (!$id) $id = $this->uri->segment(4);

        if (!$id) {
            api_response(['status' => false, 'message' => 'ID jadwal tidak diberikan'], 400);
        }

        $jadwal = $this->Jadwal_model->get_by_id($id);
        if (!$jadwal) {
            api_response(['status' => false, 'message' => 'Jadwal tidak ditemukan'], 404);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            api_response(['status' => false, 'message' => 'Data tidak ditemukan'], 400);
        }

        if (isset($input['id_mata_kuliah']) && !$this->Mata_kuliah_model->get_by_id($input['id_mata_kuliah'])) {
            api_response(['status' => false, 'message' => 'Mata kuliah tidak ditemukan'], 404);
            return;
        }

        if (isset($input['id_ruangan']) && !$this->Ruangan_model->get_by_id($input['id_ruangan'])) {
            api_response(['status' => false, 'message' => 'Ruangan tidak ditemukan'], 404);
            return;
        }

        if (isset($input['nidn']) && !$this->Dosen_model->get_by_nidn($input['nidn'])) {
            api_response(['status' => false, 'message' => 'Dosen tidak ditemukan'], 404);
            return;
        }

        $this->Jadwal_model->update($id, $input);
        api_response(['status' => true, 'message' => 'Jadwal berhasil diperbarui'], 200);
    }

    public function delete($id = null) {
        // require Bearer token (admin)
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if ($user->role !== 'admin') {
            api_response(['status' => false, 'message' => 'Forbidden: admin only'], 403);
        }
        if (!$id) $id = $this->uri->segment(4);

        if (!$id) {
            api_response(['status' => false, 'message' => 'ID jadwal tidak diberikan'], 400);
        }

        $data = $this->Jadwal_model->get_by_id($id);
        if (!$data) {
            api_response(['status' => false, 'message' => 'Jadwal tidak ditemukan'], 404);
        }

        $this->Jadwal_model->delete($id);
        api_response(['status' => true, 'message' => 'Jadwal berhasil dihapus'], 200);
    }
}

