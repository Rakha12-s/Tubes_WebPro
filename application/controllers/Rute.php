<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rute extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Rute'); 
        
        // Fitur Keamanan: Cek apakah user sudah login. Jika belum, tendang ke halaman login!
        if(!$this->session->userdata('nama_user')) {
            redirect('auth');
        }
    }

    public function index()
    {
        // Ambil data rute dari model, simpan ke dalam array $data
        $data['jadwal_bus'] = $this->M_Rute->get_semua_rute();
        
        // Lempar array $data tersebut ke halaman rute.php
        $this->load->view('rute', $data);
    }

}