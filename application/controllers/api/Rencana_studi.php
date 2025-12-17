<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rencana_studi extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';

    public function __construct() {
        parent::__construct();
        $this->load->model(['Rencana_studi_model', 'Mahasiswa_model', 'Jadwal_model']);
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

        // Filter berdasarkan role
        if ($user->role === 'admin') {
            // Admin bisa lihat semua rencana studi
            $nim = $this->input->get('nim');
            if ($nim) {
                $data = $this->Rencana_studi_model->get_by_nim($nim);
            } else {
                $data = $this->Rencana_studi_model->get_all();
            }
        } elseif ($user->role === 'mahasiswa') {
            // Mahasiswa hanya bisa lihat rencana studi milik sendiri
            $data = $this->Rencana_studi_model->get_by_nim($user->kode_peran);
        } elseif ($user->role === 'dosen') {
            // Dosen bisa lihat rencana studi untuk jadwal milik mereka
            $nim = $this->input->get('nim');
            if ($nim) {
                $data = $this->Rencana_studi_model->get_by_nim($nim);
            } else {
                $data = $this->Rencana_studi_model->get_all();
            }
        } else {
            api_response(['status' => false, 'message' => 'Unauthorized'], 403);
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
            echo json_encode(['status' => false, 'message' => 'ID rencana studi tidak diberikan']);
            return;
        }

        $data = $this->Rencana_studi_model->get_by_id($id);
        if ($data) {
            api_response(['status' => true, 'data' => $data], 200);
        } else {
            api_response(['status' => false, 'message' => 'Rencana studi tidak ditemukan'], 404);
        }
    }

    public function create() {
        // require Bearer token (admin/mahasiswa)
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || empty($input['nim']) || empty($input['id_jadwal'])) {
            api_response(['status' => false, 'message' => 'nim dan id_jadwal wajib diisi'], 400);
        }

        if (!$this->Mahasiswa_model->get_by_nim($input['nim'])) {
            api_response(['status' => false, 'message' => 'Mahasiswa tidak ditemukan'], 404);
        }

        if (!$this->Jadwal_model->get_by_id($input['id_jadwal'])) {
            api_response(['status' => false, 'message' => 'Jadwal tidak ditemukan'], 404);
        }

        if ($this->Rencana_studi_model->exists_by_nim_and_jadwal($input['nim'], $input['id_jadwal'])) {
            api_response(['status' => false, 'message' => 'Mata kuliah sudah diambil oleh mahasiswa ini'], 409);
        }

        $payload = [
            'nim' => $input['nim'],
            'id_jadwal' => $input['id_jadwal'],
            'nilai_angka' => $input['nilai_angka'] ?? null,
            'nilai_huruf' => $input['nilai_huruf'] ?? null,
            'nilai_mutu'  => $input['nilai_mutu']  ?? null,
        ];

        $this->Rencana_studi_model->insert($payload);
        api_response(['status' => true, 'message' => 'Rencana studi berhasil ditambahkan'], 201);
    }

    public function update($id = null) {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if (!$id) $id = $this->uri->segment(4);

        if (!$id) {
            api_response(['status' => false, 'message' => 'ID rencana studi tidak diberikan'], 400);
        }

        $data_lama = $this->Rencana_studi_model->get_by_id($id);
        if (!$data_lama) {
            api_response(['status' => false, 'message' => 'Rencana studi tidak ditemukan'], 404);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            api_response(['status' => false, 'message' => 'Data tidak ditemukan'], 400);
        }

        if (isset($input['nim']) && $input['nim'] !== $data_lama->nim) {
            if (!$this->Mahasiswa_model->get_by_nim($input['nim'])) {
                api_response(['status' => false, 'message' => 'Mahasiswa tidak ditemukan'], 404);
                return;
            }
        }

        if (isset($input['id_jadwal']) && $input['id_jadwal'] != $data_lama->id_jadwal) {
            if (!$this->Jadwal_model->get_by_id($input['id_jadwal'])) {
                api_response(['status' => false, 'message' => 'Jadwal tidak ditemukan'], 404);
                return;
            }

            if ($this->Rencana_studi_model->exists_by_nim_and_jadwal($input['nim'] ?? $data_lama->nim, $input['id_jadwal'])) {
                api_response(['status' => false, 'message' => 'Mata kuliah sudah diambil oleh mahasiswa ini'], 409);
                return;
            }
        }
        $this->Rencana_studi_model->update($id, $input);
        api_response(['status' => true, 'message' => 'Rencana studi berhasil diperbarui'], 200);
    }

    public function delete($id = null) {
        // require Bearer token
        $user = $this->check_bearer_token();
        if (!$user) {
            api_response(['status' => false, 'message' => 'Authentication required'], 401);
        }
        if (!$id) $id = $this->uri->segment(4);

        if (!$id) {
            api_response(['status' => false, 'message' => 'ID rencana studi tidak diberikan'], 400);
        }

        $data = $this->Rencana_studi_model->get_by_id($id);
        if (!$data) {
            api_response(['status' => false, 'message' => 'Rencana studi tidak ditemukan'], 404);
        }

        $this->Rencana_studi_model->delete($id);
        api_response(['status' => true, 'message' => 'Rencana studi berhasil dihapus'], 200);
    }
}

