<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mata_kuliah extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';
    private $API_BASE = 'index.php/api/mata_kuliah';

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
        $this->load->view('mata_kuliah/index', $data);
    }

    public function tambah() {
        $this->form_validation->set_rules('kode_mata_kuliah', 'Kode Mata Kuliah', 'required');
        $this->form_validation->set_rules('nama_mata_kuliah', 'Nama Mata Kuliah', 'required');
        $this->form_validation->set_rules('sks', 'SKS', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('mata_kuliah/tambah');
        } else {
            $data = [
                'kode_mata_kuliah' => $this->input->post('kode_mata_kuliah'),
                'nama_mata_kuliah' => $this->input->post('nama_mata_kuliah'),
                'sks' => $this->input->post('sks')
            ];

            $api_url = base_url($this->API_BASE . '/create');
            $result = $this->call_api($api_url, 'POST', $data);

            if ($result && isset($result->status) && $result->status) {
                $this->session->set_flashdata('success', 'Mata kuliah berhasil ditambahkan.');
                redirect('mata_kuliah');
            } else {
                $message = isset($result->message) ? $result->message : 'Gagal menambahkan mata kuliah.';
                $this->session->set_flashdata('error', $message);
                redirect('mata_kuliah/tambah');
            }
        }
    }

    public function edit($id) {
        $api_url = base_url($this->API_BASE . '/detail/' . $id);
        $result = $this->call_api($api_url, 'GET');
        
        if (!$result || !isset($result->status) || !$result->status || !isset($result->data)) {
            $this->session->set_flashdata('error', 'Mata kuliah tidak ditemukan.');
            redirect('mata_kuliah');
            return;
        }
        
        $data['mata_kuliah'] = $result->data;

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama_mata_kuliah', 'Nama Mata Kuliah', 'required');
            $this->form_validation->set_rules('sks', 'SKS', 'required|numeric');

            if ($this->form_validation->run() == FALSE) {
                $this->load->view('mata_kuliah/edit', $data);
            } else {
                $update = [
                    'nama_mata_kuliah' => $this->input->post('nama_mata_kuliah'),
                    'sks' => $this->input->post('sks')
                ];

                $api_url_update = base_url($this->API_BASE . '/update/' . $id);
                $result_update = $this->call_api($api_url_update, 'PUT', $update);

                if ($result_update && isset($result_update->status) && $result_update->status) {
                    $this->session->set_flashdata('success', 'Mata kuliah berhasil diperbarui.');
                    redirect('mata_kuliah');
                } else {
                    $message = isset($result_update->message) ? $result_update->message : 'Gagal memperbarui mata kuliah.';
                    $this->session->set_flashdata('error', $message);
                    $this->load->view('mata_kuliah/edit', $data);
                }
            }
        } else {
            $this->load->view('mata_kuliah/edit', $data);
        }
    }

    public function hapus($id) {
        $api_url = base_url($this->API_BASE . '/delete/' . $id);
        $result = $this->call_api($api_url, 'DELETE');
        
        if ($result && isset($result->status) && $result->status) {
            $this->session->set_flashdata('success', 'Mata kuliah berhasil dihapus.');
        } else {
            $message = isset($result->message) ? $result->message : 'Gagal menghapus mata kuliah.';
            $this->session->set_flashdata('error', $message);
        }
        
        redirect('mata_kuliah');
    }
}
