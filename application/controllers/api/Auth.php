<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Auth_model','Auth_token_model']);
        $this->load->helper('api');
    }

    // POST: { "username": "...", "password": "..." }
    public function token() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['username']) || !isset($input['password'])) {
            api_response(['status' => false, 'message' => 'Username/password required'], 400);
        }

        $username = $input['username'];
        $password = $input['password'];

        $user = $this->db->get_where('user', ['username' => $username])->row();
        if (!$user || !password_verify($password, $user->password)) {
            api_response(['status' => false, 'message' => 'Invalid credentials'], 401);
        }

        // buat token
        $plain = $this->Auth_token_model->create_token($user->id_user);
        if ($plain) {
            api_response(['status' => true, 'token' => $plain, 'user' => ['id_user'=>$user->id_user,'username'=>$user->username,'role'=>$user->role]], 200);
        } else {
            api_response(['status' => false, 'message' => 'Failed to create token'], 500);
        }
    }
}
