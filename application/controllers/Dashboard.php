<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index() {
        $role = $this->session->userdata('role');

        if ($role == 'admin') {
            $this->load->view('dashboard/admin');
        } elseif ($role == 'dosen') {
            $this->load->view('dashboard/dosen');
        } elseif ($role == 'mahasiswa') {
            $this->load->view('dashboard/mahasiswa');
        }
    }
}
