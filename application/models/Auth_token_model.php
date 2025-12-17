<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_token_model extends CI_Model {

    private $table = 'api_tokens';

    public function create_token($id_user, $ttl_seconds = 86400) {
        $plain = bin2hex(random_bytes(32));
        $hash = password_hash($plain, PASSWORD_DEFAULT);
        $now = date('Y-m-d H:i:s');
        $expires = date('Y-m-d H:i:s', time() + $ttl_seconds);

        $data = [
            'id_user' => $id_user,
            'token_hash' => $hash,
            'expires_at' => $expires,
            'created_at' => $now
        ];

        $this->db->insert($this->table, $data);
        if ($this->db->affected_rows() > 0) {
            return $plain; // return plain token to caller once
        }
        return false;
    }

    public function verify_token($plain) {
        // Cari token yang belum expire
        $now = date('Y-m-d H:i:s');
        $rows = $this->db->get_where($this->table, ['expires_at >=' => $now])->result();
        foreach ($rows as $r) {
            if (password_verify($plain, $r->token_hash)) {
                // ambil user
                $user = $this->db->get_where('user', ['id_user' => $r->id_user])->row();
                if ($user) return $user;
            }
        }
        return false;
    }

    public function revoke_user_tokens($id_user) {
        $this->db->where('id_user', $id_user)->delete($this->table);
        return $this->db->affected_rows();
    }

}
