<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tiket extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Tiket');
        if(!$this->session->userdata('id_user')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');
        $data['tiket_saya'] = $this->M_Tiket->get_tiket_user($id_user);
        $this->load->view('tiket_saya', $data);
    }

    // FUNGSI YANG DIUBAH: Sekarang hanya mengarahkan ke halaman Checkout
    public function pesan($id_rute)
    {
        // Ambil info rute beserta harganya dari database
        $data['rute'] = $this->M_Tiket->get_rute_by_id($id_rute);
        
        // Tampilkan halaman checkout
        $this->load->view('checkout', $data);
    }

    // FUNGSI BARU: Mengeksekusi pembayaran dan membuat tiket
    public function proses_bayar()
    {
        // Tangkap ID Rute dari form checkout
        $id_rute = $this->input->post('rute_id');
        
        // Generate Kode QR
        $kode_qr = 'QR-' . strtoupper(substr(uniqid(), -6));

        $data_transaksi = array(
            'user_id' => $this->session->userdata('id_user'),
            'rute_id' => $id_rute,
            'kode_qr' => $kode_qr,
            'status_pembayaran' => 'Lunas' 
        );

        // Eksekusi ke database
        $this->M_Tiket->buat_transaksi($data_transaksi); 
        $this->M_Tiket->kurangi_kuota($id_rute); 

        // Notifikasi dan arahkan ke halaman Tiket Saya
        echo "<script>alert('Pembayaran Berhasil! Tiket Anda telah diterbitkan.'); window.location.href='".site_url('tiket')."';</script>";
    }

}