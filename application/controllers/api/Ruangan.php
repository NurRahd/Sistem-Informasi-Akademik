<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ruangan extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';

    public function __construct() {
        parent::__construct();
        $this->load->model('Ruangan_model');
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
        $data = $this->Ruangan_model->get_all();
        api_response(['status' => true, 'data' => $data], 200);
    }

    public function detail($id = null) {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }

        if ($id === null) {
            echo json_encode(['status' => false, 'message' => 'ID ruangan tidak diberikan']);
            return;
        }

        $data = $this->Ruangan_model->get_by_id($id);
        if ($data) {
            api_response(['status' => true, 'data' => $data], 200);
        } else {
            api_response(['status' => false, 'message' => 'Ruangan tidak ditemukan'], 404);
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

        if (!$input || empty($input['nama_ruangan'])) {
            api_response(['status' => false, 'message' => 'Nama ruangan wajib diisi'], 400);
        }

        $this->Ruangan_model->insert([
            'nama_ruangan' => $input['nama_ruangan']
        ]);

        api_response(['status' => true, 'message' => 'Ruangan berhasil ditambahkan'], 201);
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
            echo json_encode(['status' => false, 'message' => 'ID ruangan tidak diberikan']);
            return;
        }

        $data_lama = $this->Ruangan_model->get_by_id($id);
        if (!$data_lama) {
            api_response(['status' => false, 'message' => 'Ruangan tidak ditemukan'], 404);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['nama_ruangan'])) {
            api_response(['status' => false, 'message' => 'Nama ruangan wajib diisi'], 400);
        }

        $this->Ruangan_model->update($id, ['nama_ruangan' => $input['nama_ruangan']]);
        api_response(['status' => true, 'message' => 'Ruangan berhasil diperbarui'], 200);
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
            echo json_encode(['status' => false, 'message' => 'ID ruangan tidak diberikan']);
            return;
        }

        $data = $this->Ruangan_model->get_by_id($id);
        if (!$data) {
            api_response(['status' => false, 'message' => 'Ruangan tidak ditemukan'], 404);
        }

        $this->Ruangan_model->delete($id);
        api_response(['status' => true, 'message' => 'Ruangan berhasil dihapus'], 200);
    }
}

