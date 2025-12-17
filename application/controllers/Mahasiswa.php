<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    private $API_KEY = '12345-ABCDEF';
    private $API_BASE = 'index.php/api/mahasiswa';

    public function __construct() {
        parent::__construct();
        $this->load->library(['form_validation', 'session']);
    }

    private function call_api($url, $method = 'GET', $data = null) {
        $ch = curl_init();
        // gunakan full URL yang diberikan; sertakan Authorization header jika session menyimpan api_token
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
        $curl_error = curl_error($ch);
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
        $this->load->view('mahasiswa/index', $data);
    }

    public function tambah() {
        $this->form_validation->set_rules('nim', 'NIM', 'required');
        $this->form_validation->set_rules('nama', 'Nama', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('mahasiswa/tambah');
        } else {
            $data = [
                'nim' => $this->input->post('nim'),
                'nama' => $this->input->post('nama')
            ];

            $api_url = base_url($this->API_BASE . '/create');
            $result = $this->call_api($api_url, 'POST', $data);

            if ($result && isset($result->status) && $result->status) {
                $this->session->set_flashdata('success', 'Mahasiswa berhasil ditambahkan.');
                redirect('mahasiswa');
            } else {
                $message = isset($result->message) ? $result->message : 'Gagal menambahkan mahasiswa.';
                $this->session->set_flashdata('error', $message);
                redirect('mahasiswa/tambah');
            }
        }
    }

    public function edit($nim) {
        $api_url = base_url($this->API_BASE . '/detail/' . $nim);
        $result = $this->call_api($api_url, 'GET');
        
        if (!$result || !isset($result->status) || !$result->status || !isset($result->data)) {
            $this->session->set_flashdata('error', 'Mahasiswa tidak ditemukan.');
            redirect('mahasiswa');
            return;
        }
        
        $data['mahasiswa'] = $result->data;

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama', 'Nama', 'required');
            
            if ($this->form_validation->run() == FALSE) {
                $this->load->view('mahasiswa/edit', $data);
            } else {
                $update = [
                    'nama' => $this->input->post('nama')
                ];

                $api_url_update = base_url($this->API_BASE . '/update/' . $nim);
                $result_update = $this->call_api($api_url_update, 'PUT', $update);

                if ($result_update && isset($result_update->status) && $result_update->status) {
                    $this->session->set_flashdata('success', 'Data mahasiswa berhasil diupdate.');
                    redirect('mahasiswa');
                } else {
                    $message = isset($result_update->message) ? $result_update->message : 'Gagal mengupdate data mahasiswa.';
                    $this->session->set_flashdata('error', $message);
                    $this->load->view('mahasiswa/edit', $data);
                }
            }
        } else {
            $this->load->view('mahasiswa/edit', $data);
        }
    }

    public function hapus($nim) {
        $api_url = base_url($this->API_BASE . '/delete/' . $nim);
        $result = $this->call_api($api_url, 'DELETE');
        
        if ($result && isset($result->status) && $result->status) {
            $this->session->set_flashdata('success', 'Mahasiswa berhasil dihapus.');
        } else {
            $message = isset($result->message) ? $result->message : 'Gagal menghapus mahasiswa.';
            $this->session->set_flashdata('error', $message);
        }
        
        redirect('mahasiswa');
    }

    public function simpan_nilai($id_jadwal) {
        $data_nilai = $this->input->post('nilai');

        foreach ($data_nilai as $id_rs => $nilai) {
            $angka = $nilai['angka'];
            $huruf = $nilai['huruf'];
            $mutu = $nilai['mutu'];

            $this->db->where('id_rencana_studi', $id_rs);
            $this->db->update('rencana_studi', [
                'nilai_angka' => $angka,
                'nilai_huruf' => $huruf,
                'nilai_mutu' => $mutu
            ]);
        }

        $this->session->set_flashdata('success', 'Nilai berhasil disimpan!');
        redirect('nilai/input/'.$id_jadwal);
    }

    public function rencana_studi() {
        if ($this->session->userdata('role') != 'mahasiswa') {
            redirect('auth');
        }

        $nim = $this->session->userdata('kode_peran');

        // ambil semua jadwal dengan detail MK dan dosen
        $this->db->select('j.*, mk.nama_mata_kuliah, mk.kode_mata_kuliah, mk.sks, d.nama AS nama_dosen, r.nama_ruangan');
        $this->db->from('jadwal j');
        $this->db->join('mata_kuliah mk', 'j.id_mata_kuliah = mk.id_mata_kuliah');
        $this->db->join('dosen d', 'j.nidn = d.nidn');
        $this->db->join('ruangan r', 'j.id_ruangan = r.id_ruangan');
        $jadwal = $this->db->get()->result();

        // ambil KRS mahasiswa (jadwal yang sudah diambil)
        $ambil = $this->db->get_where('rencana_studi', ['nim' => $nim])->result();
        $ambil_ids = array_map(fn($a) => $a->id_jadwal, $ambil);

        $this->load->view('mahasiswa/rencana_studi', [
            'jadwal' => $jadwal,
            'ambil_ids' => $ambil_ids
        ]);
    }

    public function ambil_krs($id_jadwal) {
        if ($this->session->userdata('role') != 'mahasiswa') {
            redirect('auth');
        }

        $nim = $this->session->userdata('kode_peran');

        // cek apakah sudah diambil
        $cek = $this->db->get_where('rencana_studi', [
            'nim' => $nim,
            'id_jadwal' => $id_jadwal
        ])->row();

        if (!$cek) {
            $this->db->insert('rencana_studi', [
                'nim' => $nim,
                'id_jadwal' => $id_jadwal
            ]);
            $this->session->set_flashdata('success', 'Mata kuliah berhasil diambil.');
        } else {
            $this->session->set_flashdata('warning', 'Mata kuliah sudah diambil sebelumnya.');
        }

        redirect('mahasiswa/rencana_studi');
    }

}
