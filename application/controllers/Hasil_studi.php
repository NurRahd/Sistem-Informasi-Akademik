<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hasil_studi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url']);
        $this->load->library('session');
    }

    public function index() {
        if ($this->session->userdata('role') != 'mahasiswa') {
            redirect('auth');
        }

        $nim = $this->session->userdata('kode_peran');

        $query = $this->db->query("
            SELECT 
                mk.kode_mata_kuliah,
                rs.id_rencana_studi,
                mk.nama_mata_kuliah,
                mk.sks,
                rs.nilai_angka,
                rs.nilai_huruf,
                nm.nilai_mutu
            FROM rencana_studi rs
            JOIN jadwal j ON j.id = rs.id_jadwal
            JOIN mata_kuliah mk ON mk.id_mata_kuliah = j.id_mata_kuliah
            LEFT JOIN nilai_mutu nm ON nm.nilai_huruf = rs.nilai_huruf
            WHERE rs.nim = '$nim'
        ");

        $data['hasil'] = $query->result();

        // Hitung IPK
        $total_sks = 0;
        $total_mutu = 0;
        foreach ($data['hasil'] as $h) {
            if (!empty($h->nilai_mutu)) {
                $total_sks += $h->sks;
                $total_mutu += $h->nilai_mutu * $h->sks;
            }
        }

        $data['total_sks'] = $total_sks;
        $data['total_mutu'] = $total_mutu;
        $data['ipk'] = ($total_sks > 0) ? round($total_mutu / $total_sks, 2) : 0;

        $this->load->view('mahasiswa/hasil_studi', $data);
    }

    
}
