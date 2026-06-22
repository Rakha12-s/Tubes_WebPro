<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Rute');
        
        // Fitur Wajib REST API: Mengizinkan akses dari luar (CORS) 
        // dan mengubah tipe konten halaman menjadi JSON
        header('Access-Control-Allow-Origin: *');
        header('Content-Type: application/json');
    }

    // Endpoint 1: GET Semua Rute (Metode Read)
    public function get_rute()
    {
        // Ambil data dari database melalui model
        $data = $this->M_Rute->get_semua_rute();
        
        // Buat struktur respons API standar (ada status, pesan, dan data)
        $response = array(
            'status' => 200,
            'message' => 'Berhasil mengambil jadwal bus',
            'data' => $data
        );

        // Cetak output sebagai JSON
        echo json_encode($response);
    }
}