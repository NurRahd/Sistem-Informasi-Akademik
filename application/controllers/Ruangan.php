<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ruangan extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';
    private $API_BASE = 'index.php/api/ruangan';

    public function __construct() {
        parent::__construct();
        $this->load->library(['form_validation', 'session']);
    }

    private function call_api($url, $method = 'GET', $data = null) {
        $ch = curl_init();
        // gunakan full URL yang diberikan; sertakan header Authorization jika session menyimpan api_token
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
        $this->load->view('ruangan/index', $data);
    }

    public function tambah() {
        $this->form_validation->set_rules('nama_ruangan', 'Nama Ruangan', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('ruangan/tambah');
        } else {
            $data = [
                'nama_ruangan' => $this->input->post('nama_ruangan')
            ];

            $api_url = base_url($this->API_BASE . '/create');
            $result = $this->call_api($api_url, 'POST', $data);

            if ($result && isset($result->status) && $result->status) {
                $this->session->set_flashdata('success', 'Ruangan berhasil ditambahkan.');
                redirect('ruangan');
            } else {
                $message = isset($result->message) ? $result->message : 'Gagal menambahkan ruangan.';
                $this->session->set_flashdata('error', $message);
                redirect('ruangan/tambah');
            }
        }
    }

    public function edit($id) {
        $api_url = base_url($this->API_BASE . '/detail/' . $id);
        $result = $this->call_api($api_url, 'GET');
        
        if (!$result || !isset($result->status) || !$result->status || !isset($result->data)) {
            $this->session->set_flashdata('error', 'Ruangan tidak ditemukan.');
            redirect('ruangan');
            return;
        }
        
        $data['ruangan'] = $result->data;

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama_ruangan', 'Nama Ruangan', 'required');
            if ($this->form_validation->run() == FALSE) {
                $this->load->view('ruangan/edit', $data);
            } else {
                $update = [
                    'nama_ruangan' => $this->input->post('nama_ruangan')
                ];

                $api_url_update = base_url($this->API_BASE . '/update/' . $id);
                $result_update = $this->call_api($api_url_update, 'PUT', $update);

                if ($result_update && isset($result_update->status) && $result_update->status) {
                    $this->session->set_flashdata('success', 'Ruangan berhasil diperbarui.');
                    redirect('ruangan');
                } else {
                    $message = isset($result_update->message) ? $result_update->message : 'Gagal memperbarui ruangan.';
                    $this->session->set_flashdata('error', $message);
                    $this->load->view('ruangan/edit', $data);
                }
            }
        } else {
            $this->load->view('ruangan/edit', $data);
        }
    }

    public function hapus($id) {
        $api_url = base_url($this->API_BASE . '/delete/' . $id);
        $result = $this->call_api($api_url, 'DELETE');
        
        if ($result && isset($result->status) && $result->status) {
            $this->session->set_flashdata('success', 'Ruangan berhasil dihapus.');
        } else {
            $message = isset($result->message) ? $result->message : 'Gagal menghapus ruangan.';
            $this->session->set_flashdata('error', $message);
        }
        
        redirect('ruangan');
    }
}
