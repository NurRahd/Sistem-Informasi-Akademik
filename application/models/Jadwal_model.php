<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_model extends CI_Model {

    private $table = 'jadwal';

    public function get_all() {
        // include kode_mata_kuliah and sks so views can access them without notices
        $this->db->select('jadwal.*, mata_kuliah.kode_mata_kuliah, mata_kuliah.nama_mata_kuliah, mata_kuliah.sks, dosen.nama as nama_dosen, ruangan.nama_ruangan');
        $this->db->from($this->table);
        $this->db->join('mata_kuliah', 'mata_kuliah.id_mata_kuliah = jadwal.id_mata_kuliah');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
        $this->db->join('ruangan', 'ruangan.id_ruangan = jadwal.id_ruangan');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    // Get jadwal for dosen (filter by nidn)
    public function get_for_dosen($nidn) {
        $this->db->select('jadwal.*, mata_kuliah.kode_mata_kuliah, mata_kuliah.nama_mata_kuliah, mata_kuliah.sks, dosen.nama as nama_dosen, ruangan.nama_ruangan');
        $this->db->from($this->table);
        $this->db->join('mata_kuliah', 'mata_kuliah.id_mata_kuliah = jadwal.id_mata_kuliah');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
        $this->db->join('ruangan', 'ruangan.id_ruangan = jadwal.id_ruangan');
        $this->db->where('jadwal.nidn', $nidn);
        return $this->db->get()->result();
    }

    // Get all jadwal (for admin)
    public function get_all_for_admin() {
        return $this->get_all();
    }

    // Get jadwal for mahasiswa (all active/available jadwal)
    public function get_all_for_mahasiswa() {
        $this->db->select('jadwal.*, mata_kuliah.kode_mata_kuliah, mata_kuliah.nama_mata_kuliah, mata_kuliah.sks, dosen.nama as nama_dosen, ruangan.nama_ruangan');
        $this->db->from($this->table);
        $this->db->join('mata_kuliah', 'mata_kuliah.id_mata_kuliah = jadwal.id_mata_kuliah');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
        $this->db->join('ruangan', 'ruangan.id_ruangan = jadwal.id_ruangan');
        return $this->db->get()->result();
    }
}
