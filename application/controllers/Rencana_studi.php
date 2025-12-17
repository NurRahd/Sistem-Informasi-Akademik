<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rencana_studi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
        $this->load->model('Rencana_studi_model');
    }

    public function index() {
        if ($this->session->userdata('role') != 'mahasiswa') {
            redirect('auth');
        }

        $nim = $this->session->userdata('kode_peran');

        $this->db->select('
            j.*,
            mk.kode_mata_kuliah,
            mk.nama_mata_kuliah,
            mk.sks,
            d.nama AS nama_dosen,
            r.nama_ruangan
            
        ');
        $this->db->from('jadwal j');
        $this->db->join('mata_kuliah mk', 'j.id_mata_kuliah = mk.id_mata_kuliah', 'left');
        $this->db->join('dosen d', 'j.nidn = d.nidn', 'left');
        $this->db->join('ruangan r', 'j.id_ruangan = r.id_ruangan', 'left');
        $jadwal = $this->db->get()->result();

        // ambil jadwal yang sudah diambil mahasiswa
        $ambil = $this->db->get_where('rencana_studi', ['nim' => $nim])->result();
        $ambil_ids = array_map(fn($a) => $a->id_jadwal, $ambil);

        $this->load->view('mahasiswa/rencana_studi', [
            'jadwal' => $jadwal,
            'ambil_ids' => $ambil_ids
        ]);
    }

    public function batal($id_jadwal) {
        $nim = $this->session->userdata('kode_peran');
        $this->db->where(['id_jadwal' => $id_jadwal, 'nim' => $nim])->delete('rencana_studi');
        $this->session->set_flashdata('success', 'Rencana studi berhasil dibatalkan.');
        redirect('rencana_studi');
    }


    public function simpan() {
        if ($this->session->userdata('role') != 'mahasiswa') {
            redirect('auth');
        }

        $nim = $this->session->userdata('kode_peran');
        $pilihan = $this->input->post('id_jadwal');

        $this->Rencana_studi_model->hapus_semua($nim);

        if ($pilihan) {
            foreach ($pilihan as $id_jadwal) {
                $this->Rencana_studi_model->tambah($nim, $id_jadwal);
            }
        }

        $this->session->set_flashdata('success', 'Rencana studi berhasil disimpan!');
        redirect('rencana_studi');
    }
}
