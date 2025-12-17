<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rencana_studi_model extends CI_Model {

    private $table = 'rencana_studi';

    public function get_all_jadwal() {
        $this->db->select('jadwal.*, mata_kuliah.nama_mata_kuliah, dosen.nama as nama_dosen, ruangan.nama_ruangan');
        $this->db->from('jadwal');
        $this->db->join('mata_kuliah', 'mata_kuliah.id_mata_kuliah = jadwal.id_mata_kuliah');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
        $this->db->join('ruangan', 'ruangan.id_ruangan = jadwal.id_ruangan');
        return $this->db->get()->result();
    }

    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function get_by_nim($nim) {
        return $this->db->get_where($this->table, ['nim' => $nim])->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id_rencana_studi' => $id])->row();
    }

    public function tambah($nim, $id_jadwal) {
        $data = [
            'nim' => $nim,
            'id_jadwal' => $id_jadwal
        ];
        return $this->db->insert($this->table, $data);
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        $this->db->where('id_rencana_studi', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id_rencana_studi', $id);
        return $this->db->delete($this->table);
    }

    public function exists_by_nim_and_jadwal($nim, $id_jadwal) {
        return (bool) $this->db
            ->where(['nim' => $nim, 'id_jadwal' => $id_jadwal])
            ->get($this->table)
            ->row();
    }

    public function hapus_semua($nim) {
        return $this->db->delete($this->table, ['nim' => $nim]);
    }
    
}
