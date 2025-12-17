<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';
    private $API_BASE = 'index.php/api/jadwal';

    public function __construct() {
        parent::__construct();
        $this->load->library(['form_validation', 'session']);
    }

    private function call_api($url, $method = 'GET', $data = null) {
        $ch = curl_init();
        $url_with_key = $url;
        curl_setopt($ch, CURLOPT_URL, $url_with_key);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $headers = ['Content-Type: application/json'];
        if ($this->session->userdata('api_token')) {
            $headers[] = 'Authorization: Bearer ' . $this->session->userdata('api_token');
        }

        // always send headers (including Authorization) for all requests
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        if ($method == 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } elseif ($method == 'PUT') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } elseif ($method == 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        }
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code == 200 && $response !== false) {
            return json_decode($response);
        }
        return null;
    }

    public function index() {
        // Pass API URL ke view untuk dipanggil via JavaScript
        $data['api_url'] = base_url($this->API_BASE);
        $data['api_key'] = $this->API_KEY;
        $this->load->view('jadwal/index', $data);
    }

    public function tambah() {
        // Ambil data dropdown dari API
        $mk_result = $this->call_api(base_url('index.php/api/mata_kuliah'), 'GET');
        $dosen_result = $this->call_api(base_url('index.php/api/dosen'), 'GET');
        $ruangan_result = $this->call_api(base_url('index.php/api/ruangan'), 'GET');
        
        $data['mata_kuliah'] = ($mk_result && isset($mk_result->data)) ? $mk_result->data : [];
        $data['dosen'] = ($dosen_result && isset($dosen_result->data)) ? $dosen_result->data : [];
        $data['ruangan'] = ($ruangan_result && isset($ruangan_result->data)) ? $ruangan_result->data : [];

        $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required');
        $this->form_validation->set_rules('hari', 'Hari', 'required');
        $this->form_validation->set_rules('jam_mulai', 'Jam_mulai', 'required');
        $this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('jadwal/tambah', $data);
        } else {
            $insert = [
                'nama_kelas' => $this->input->post('nama_kelas'),
                'id_mata_kuliah' => $this->input->post('id_mata_kuliah'),
                'id_ruangan' => $this->input->post('id_ruangan'),
                'nidn' => $this->input->post('nidn'),
                'hari' => $this->input->post('hari'),
                'jam_mulai' => $this->input->post('jam_mulai'),
                'jam_selesai' => $this->input->post('jam_selesai'),
            ];

            $api_url = base_url($this->API_BASE . '/create');
            $result = $this->call_api($api_url, 'POST', $insert);

            if ($result && isset($result->status) && $result->status) {
                $this->session->set_flashdata('success', 'Jadwal berhasil ditambahkan.');
                redirect('jadwal');
            } else {
                $message = isset($result->message) ? $result->message : 'Gagal menambahkan jadwal.';
                $this->session->set_flashdata('error', $message);
                redirect('jadwal/tambah');
            }
        }
    }

    public function edit($id) {
        $api_url = base_url($this->API_BASE . '/detail/' . $id);
        $result = $this->call_api($api_url, 'GET');
        
        if (!$result || !isset($result->status) || !$result->status || !isset($result->data)) {
            $this->session->set_flashdata('error', 'Jadwal tidak ditemukan.');
            redirect('jadwal');
            return;
        }
        
        $data['jadwal'] = $result->data;
        
        // Ambil data dropdown dari API
        $mk_result = $this->call_api(base_url('index.php/api/mata_kuliah'), 'GET');
        $dosen_result = $this->call_api(base_url('index.php/api/dosen'), 'GET');
        $ruangan_result = $this->call_api(base_url('index.php/api/ruangan'), 'GET');
        
        $data['mata_kuliah'] = ($mk_result && isset($mk_result->data)) ? $mk_result->data : [];
        $data['dosen'] = ($dosen_result && isset($dosen_result->data)) ? $dosen_result->data : [];
        $data['ruangan'] = ($ruangan_result && isset($ruangan_result->data)) ? $ruangan_result->data : [];

        $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required');
        $this->form_validation->set_rules('hari', 'Hari', 'required');
        $this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'required');
        $this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('jadwal/edit', $data);
        } else {
            $update = [
                'nama_kelas' => $this->input->post('nama_kelas'),
                'id_mata_kuliah' => $this->input->post('id_mata_kuliah'),
                'id_ruangan' => $this->input->post('id_ruangan'),
                'nidn' => $this->input->post('nidn'),
                'hari' => $this->input->post('hari'),
                'jam_mulai' => $this->input->post('jam_mulai'),
                'jam_selesai' => $this->input->post('jam_selesai'),
            ];

            $api_url_update = base_url($this->API_BASE . '/update/' . $id);
            $result_update = $this->call_api($api_url_update, 'PUT', $update);

            if ($result_update && isset($result_update->status) && $result_update->status) {
                $this->session->set_flashdata('success', 'Jadwal berhasil diperbarui.');
                redirect('jadwal');
            } else {
                $message = isset($result_update->message) ? $result_update->message : 'Gagal memperbarui jadwal.';
                $this->session->set_flashdata('error', $message);
                $this->load->view('jadwal/edit', $data);
            }
        }
    }

    public function hapus($id) {
        $api_url = base_url($this->API_BASE . '/delete/' . $id);
        $result = $this->call_api($api_url, 'DELETE');
        
        if ($result && isset($result->status) && $result->status) {
            $this->session->set_flashdata('success', 'Jadwal berhasil dihapus.');
        } else {
            $message = isset($result->message) ? $result->message : 'Gagal menghapus jadwal.';
            $this->session->set_flashdata('error', $message);
        }
        
        redirect('jadwal');
    }
}
