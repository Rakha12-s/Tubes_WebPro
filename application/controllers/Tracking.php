<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tracking extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek login
        if(!$this->session->userdata('id_user')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $this->load->view('live_tracking');
    }

}