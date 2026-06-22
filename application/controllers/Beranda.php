<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beranda extends CI_Controller {

    public function index()
    {
        // Memanggil file tampilan beranda.php
        $this->load->view('beranda');
    }

}