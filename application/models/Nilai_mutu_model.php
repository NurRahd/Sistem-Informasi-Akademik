<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai_mutu_model extends CI_Model {

    private $table = 'nilai_mutu';

    public function get_all() {
        return $this->db->order_by('nilai_mutu', 'DESC')->get($this->table)->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id_nilai_mutu' => $id])->row();
    }

    public function get_by_huruf($huruf) {
        return $this->db->get_where($this->table, ['nilai_huruf' => $huruf])->row();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        $this->db->where('id_nilai_mutu', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id_nilai_mutu', $id);
        return $this->db->delete($this->table);
    }
}

