<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen_model extends CI_Model {

    private $table = 'dosen';

    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function get_by_nidn($nidn) {
        return $this->db->get_where($this->table, ['nidn' => $nidn])->row();
    }

    public function insert($data) {
        // Insert ke tabel dosen
        $result = $this->db->insert($this->table, $data);
        if ($result && isset($data['nidn']) && isset($data['nama'])) {
            // Insert juga ke tabel user
            $user_data = [
                'username' => $data['nidn'],
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'nama_user' => $data['nama'],
                'role' => 'dosen',
                'kode_peran' => $data['nidn']
            ];
            $this->db->insert('user', $user_data);
        }
        return $result;
    }

    public function update($nidn, $data) {
        $this->db->where('nidn', $nidn);
        return $this->db->update($this->table, $data);
    }

    public function delete($nidn) {
        $this->db->where('nidn', $nidn);
        return $this->db->delete($this->table);
    }
}
