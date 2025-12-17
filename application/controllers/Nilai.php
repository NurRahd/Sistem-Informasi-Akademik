<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(['session']);
        $this->load->database();
    }

    // Halaman 1: daftar jadwal dosen
    public function index() {
        if ($this->session->userdata('role') != 'dosen') {
            redirect('auth');
        }

        $nidn = $this->session->userdata('kode_peran'); // ambil nidn dosen dari session

        $this->db->select('j.*, mk.kode_mata_kuliah, mk.nama_mata_kuliah, mk.sks, r.nama_ruangan');
        $this->db->from('jadwal j');
        $this->db->join('mata_kuliah mk', 'j.id_mata_kuliah = mk.id_mata_kuliah');
        $this->db->join('ruangan r', 'j.id_ruangan = r.id_ruangan');
        $this->db->where('j.nidn', $nidn);
        $jadwal = $this->db->get()->result();

        $this->load->view('nilai/index', ['jadwal' => $jadwal]);
    }

    // Halaman 2: input nilai mahasiswa berdasarkan jadwal
    public function input($id_jadwal) {
        if ($this->session->userdata('role') != 'dosen') {
            redirect('auth');
        }

        $this->db->select('rs.*, m.nama, m.nim');
        $this->db->from('rencana_studi rs');
        $this->db->join('mahasiswa m', 'rs.nim = m.nim');
        $this->db->where('rs.id_jadwal', $id_jadwal);
        $mahasiswa = $this->db->get()->result();

        $this->load->view('nilai/input_nilai', [
            'mahasiswa' => $mahasiswa,
            'id_jadwal' => $id_jadwal
        ]);
    }

    // Menyimpan nilai dari dosen
    public function simpan_nilai($id_jadwal) {
        $data_nilai = $this->input->post('nilai');

        foreach ($data_nilai as $id_rs => $nilai) {
            $angka = $nilai['angka'];
            $huruf = $nilai['huruf'];
            $mutu  = $nilai['mutu'];

            $this->db->where('id_rencana_studi', $id_rs);
            $this->db->update('rencana_studi', [
                'nilai_angka' => $angka,
                'nilai_huruf' => $huruf,
                'nilai_mutu'  => $mutu
            ]);
        }

        $this->session->set_flashdata('success', 'Nilai berhasil disimpan!');
        redirect('nilai/input/'.$id_jadwal);
    }
}
