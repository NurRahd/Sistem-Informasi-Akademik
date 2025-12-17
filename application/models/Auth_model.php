<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    private $table = 'user';

    public function cek_login($username, $password) {
        $user = $this->db->get_where($this->table, ['username' => $username])->row();

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }
}
