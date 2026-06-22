<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if($this->session->userdata('role') != 'admin') {
            redirect('auth'); // Hanya admin yang boleh masuk
        }
        $this->load->model('M_Rute');
    }

    public function index() {
        $data['jadwal'] = $this->M_Rute->get_semua_rute();
        $this->load->view('admin_dashboard', $data);
    }

    // Tambahkan fungsi berikut di dalam class Admin (di bawah fungsi index):

public function tambah() {
    $this->load->view('admin_form');
}

public function simpan() {
    $data = [
        'titik_asal' => $this->input->post('titik_asal'),
        'titik_tujuan' => $this->input->post('titik_tujuan'),
        'jam_berangkat' => $this->input->post('jam_berangkat'),
        'jam_tiba' => $this->input->post('jam_tiba'),
        'harga' => $this->input->post('harga'),
        'kuota_kursi' => $this->input->post('kuota_kursi')
    ];
    $this->M_Rute->insert_rute($data);
    redirect('admin');
}

public function edit($id) {
    $data['rute'] = $this->M_Rute->get_by_id($id);
    $this->load->view('admin_form', $data);
}

public function update() {
    $id = $this->input->post('id');
    $data = [
        'titik_asal' => $this->input->post('titik_asal'),
        'titik_tujuan' => $this->input->post('titik_tujuan'),
        'jam_berangkat' => $this->input->post('jam_berangkat'),
        'jam_tiba' => $this->input->post('jam_tiba'),
        'harga' => $this->input->post('harga'),
        'kuota_kursi' => $this->input->post('kuota_kursi')
    ];
    $this->M_Rute->update_rute($id, $data);
    redirect('admin');
}

public function hapus($id) {
    $this->M_Rute->delete_rute($id);
    redirect('admin');
}
}