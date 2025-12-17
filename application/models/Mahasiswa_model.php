<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    private $table = 'mahasiswa';

    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function get_by_nim($nim) {
        return $this->db->get_where($this->table, ['nim' => $nim])->row();
    }

    public function insert($data) {
        // Insert ke tabel mahasiswa dan sinkron ke tabel user dalam transaksi
        $this->db->trans_begin();

        $this->db->insert($this->table, $data);

        if (isset($data['nim']) && isset($data['nama'])) {
            // Cek apakah user sudah ada
            $existing = $this->db->get_where('user', [
                'kode_peran' => $data['nim'],
                'role' => 'mahasiswa'
            ])->row();

            $user_data = [
                'username' => $data['nim'],
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'nama_user' => $data['nama'],
                'role' => 'mahasiswa',
                'kode_peran' => $data['nim']
            ];

            if ($existing) {
                // Jika sudah ada, lakukan update nama saja (jaga agar tidak duplikat)
                $this->db->where('id_user', $existing->id_user);
                $this->db->update('user', ['nama_user' => $data['nama']]);
            } else {
                $this->db->insert('user', $user_data);
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return true;
    }

    public function update($nim, $data) {
        // Update tabel mahasiswa dan sinkron ke tabel user dalam transaksi
        $this->db->trans_begin();

        $this->db->where('nim', $nim);
        $this->db->update($this->table, $data);

        // Sinkronisasi ke tabel user jika ada perubahan relevan
        $user_update = [];
        if (isset($data['nama'])) {
            $user_update['nama_user'] = $data['nama'];
        }

        // Jika NIM diubah, sesuaikan kode_peran dan username pada user
        if (isset($data['nim']) && $data['nim'] !== $nim) {
            $user_update['kode_peran'] = $data['nim'];
            $user_update['username'] = $data['nim'];
        }

        if (!empty($user_update)) {
            $this->db->where('kode_peran', $nim);
            $this->db->where('role', 'mahasiswa');
            $this->db->update('user', $user_update);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return true;
    }

    public function delete($nim) {
        // Hapus data mahasiswa dan akun user terkait dalam transaksi
        $this->db->trans_begin();

        $this->db->where('kode_peran', $nim);
        $this->db->where('role', 'mahasiswa');
        $this->db->delete('user');

        $this->db->where('nim', $nim);
        $this->db->delete($this->table);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return true;
    }
}
