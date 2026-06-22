<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    // Fungsi __construct ini akan dipanggil PERTAMA KALI sebelum fungsi lain berjalan.
    // Di sinilah kita "mengundang" M_Auth agar siap dipakai di mana saja.
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Auth'); 
    }

    public function index()
    {
        $this->load->view('login');
    }

    public function proses_login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $cek = $this->M_Auth->cek_login($email, $password);

        if($cek->num_rows() > 0) {
            $data_user = $cek->row(); 
            $this->session->set_userdata('nama_user', $data_user->nama);
            $this->session->set_userdata('id_user', $data_user->id);
            $this->session->set_userdata('role', $data_user->role); // Simpan role ke session
            
            // Arahkan berdasarkan role
            if($data_user->role == 'admin') {
                redirect('admin'); 
            } else {
                redirect('beranda');
            }
        } else {
            echo "<script>alert('Login Gagal!'); window.location.href='".site_url('auth')."';</script>";
        }
    }

    public function register()
    {
        $this->load->view('register');
    }

    public function proses_register()
    {
        $nama = $this->input->post('nama');
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $data_baru = array(
            'nama' => $nama,
            'email' => $email,
            'password' => $password
        );

        // Karena M_Auth sudah dipanggil di __construct, 
        // baris ini sekarang akan berjalan dengan mulus!
        $this->M_Auth->tambah_user($data_baru);

        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href='".site_url('auth')."';</script>";
    }

    public function logout()
    {
        // Menghapus semua data session yang tersimpan
        $this->session->sess_destroy();
        
        // Mengembalikan pengguna ke halaman login
        redirect('auth');
    }

}