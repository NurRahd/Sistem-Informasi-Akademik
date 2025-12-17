<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mata_kuliah extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';

    public function __construct() {
        parent::__construct();
        $this->load->model('Mata_kuliah_model');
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
        $data = $this->Mata_kuliah_model->get_all();
        api_response(['status' => true, 'data' => $data], 200);
    }

    public function detail($id = null) {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }

        if ($id === null) {
            echo json_encode(['status' => false, 'message' => 'ID mata kuliah tidak diberikan']);
            return;
        }

        $data = $this->Mata_kuliah_model->get_by_id($id);
        if ($data) {
            api_response(['status' => true, 'data' => $data], 200);
        } else {
            api_response(['status' => false, 'message' => 'Mata kuliah tidak ditemukan'], 404);
        }
    }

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

        if (!$input || empty($input['kode_mata_kuliah']) || empty($input['nama_mata_kuliah']) || !isset($input['sks'])) {
            api_response(['status' => false, 'message' => 'kode_mata_kuliah, nama_mata_kuliah, dan sks wajib diisi'], 400);
        }

        if (!is_numeric($input['sks'])) {
            api_response(['status' => false, 'message' => 'SKS harus berupa angka'], 400);
        }

        $cek = $this->db->get_where('mata_kuliah', ['kode_mata_kuliah' => $input['kode_mata_kuliah']])->row();
        if ($cek) {
            api_response(['status' => false, 'message' => 'Kode mata kuliah sudah digunakan'], 409);
        }

        $this->Mata_kuliah_model->insert([
            'kode_mata_kuliah' => $input['kode_mata_kuliah'],
            'nama_mata_kuliah' => $input['nama_mata_kuliah'],
            'sks' => $input['sks']
        ]);

        api_response(['status' => true, 'message' => 'Mata kuliah berhasil ditambahkan'], 201);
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
            echo json_encode(['status' => false, 'message' => 'ID mata kuliah tidak diberikan']);
            return;
        }

        $data_lama = $this->Mata_kuliah_model->get_by_id($id);
        if (!$data_lama) {
            api_response(['status' => false, 'message' => 'Mata kuliah tidak ditemukan'], 404);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            api_response(['status' => false, 'message' => 'Data tidak ditemukan'], 400);
        }

        if (isset($input['sks']) && !is_numeric($input['sks'])) {
            api_response(['status' => false, 'message' => 'SKS harus berupa angka'], 400);
        }

        if (isset($input['kode_mata_kuliah'])) {
            $cek = $this->db->where('kode_mata_kuliah', $input['kode_mata_kuliah'])
                            ->where('id_mata_kuliah !=', $id)
                            ->get('mata_kuliah')
                            ->row();
            if ($cek) {
                    api_response(['status' => false, 'message' => 'Kode mata kuliah sudah digunakan'], 409);
                }
        }

        $this->Mata_kuliah_model->update($id, $input);
        api_response(['status' => true, 'message' => 'Mata kuliah berhasil diperbarui'], 200);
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
            api_response(['status' => false, 'message' => 'ID mata kuliah tidak diberikan'], 400);
        }

        $data = $this->Mata_kuliah_model->get_by_id($id);
        if (!$data) {
            api_response(['status' => false, 'message' => 'Mata kuliah tidak ditemukan'], 404);
        }

        $this->Mata_kuliah_model->delete($id);
        api_response(['status' => true, 'message' => 'Mata kuliah berhasil dihapus'], 200);
    }
}

