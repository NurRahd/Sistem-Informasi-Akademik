<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai_mutu extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';

    public function __construct() {
        parent::__construct();
        $this->load->model('Nilai_mutu_model');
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
        $data = $this->Nilai_mutu_model->get_all();
        api_response(['status' => true, 'data' => $data], 200);
    }

    public function detail($id = null) {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }

        if ($id === null) {
            echo json_encode(['status' => false, 'message' => 'ID nilai mutu tidak diberikan']);
            return;
        }

        $data = $this->Nilai_mutu_model->get_by_id($id);
        if ($data) {
            api_response(['status' => true, 'data' => $data], 200);
        } else {
            api_response(['status' => false, 'message' => 'Nilai mutu tidak ditemukan'], 404);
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

        if (!$input || empty($input['nilai_huruf']) || !isset($input['nilai_mutu'])) {
            api_response(['status' => false, 'message' => 'nilai_huruf dan nilai_mutu wajib diisi'], 400);
        }

        if (!is_numeric($input['nilai_mutu'])) {
            api_response(['status' => false, 'message' => 'nilai_mutu harus berupa angka'], 400);
        }

        $cek = $this->Nilai_mutu_model->get_by_huruf($input['nilai_huruf']);
        if ($cek) {
            api_response(['status' => false, 'message' => 'Nilai huruf sudah terdaftar'], 409);
        }

        $this->Nilai_mutu_model->insert([
            'nilai_huruf' => strtoupper($input['nilai_huruf']),
            'nilai_mutu'  => (float) $input['nilai_mutu']
        ]);

        api_response(['status' => true, 'message' => 'Data nilai mutu berhasil ditambahkan'], 201);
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
            api_response(['status' => false, 'message' => 'ID nilai mutu tidak diberikan'], 400);
        }

        $data_lama = $this->Nilai_mutu_model->get_by_id($id);
        if (!$data_lama) {
            api_response(['status' => false, 'message' => 'Nilai mutu tidak ditemukan'], 404);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            api_response(['status' => false, 'message' => 'Data tidak ditemukan'], 400);
        }

        if (isset($input['nilai_mutu']) && !is_numeric($input['nilai_mutu'])) {
            api_response(['status' => false, 'message' => 'nilai_mutu harus berupa angka'], 400);
            return;
        }

        if (isset($input['nilai_huruf'])) {
            $cek = $this->db->where('nilai_huruf', $input['nilai_huruf'])
                             ->where('id_nilai_mutu !=', $id)
                             ->get('nilai_mutu')
                             ->row();
            if ($cek) {
                api_response(['status' => false, 'message' => 'Nilai huruf sudah terdaftar'], 409);
                return;
            }
            $input['nilai_huruf'] = strtoupper($input['nilai_huruf']);
        }

        if (isset($input['nilai_mutu'])) {
            $input['nilai_mutu'] = (float) $input['nilai_mutu'];
        }

        $this->Nilai_mutu_model->update($id, $input);
        api_response(['status' => true, 'message' => 'Data nilai mutu berhasil diperbarui'], 200);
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
            api_response(['status' => false, 'message' => 'ID nilai mutu tidak diberikan'], 400);
        }

        $data = $this->Nilai_mutu_model->get_by_id($id);
        if (!$data) {
            api_response(['status' => false, 'message' => 'Nilai mutu tidak ditemukan'], 404);
        }

        $this->Nilai_mutu_model->delete($id);
        api_response(['status' => true, 'message' => 'Data nilai mutu berhasil dihapus'], 200);
    }
}

