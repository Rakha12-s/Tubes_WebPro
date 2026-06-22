<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Tiket extends CI_Model {

    // Menyimpan data pesanan baru
    public function buat_transaksi($data)
    {
        $this->db->insert('transaksi_tiket', $data);
    }

    // Mengurangi kuota kursi sebanyak 1 di tabel rute_jadwal
    public function kurangi_kuota($id_rute)
    {
        $this->db->set('kuota_kursi', 'kuota_kursi-1', FALSE);
        $this->db->where('id', $id_rute);
        $this->db->update('rute_jadwal');
    }

// Mengambil data satu rute spesifik berdasarkan ID
    public function get_rute_by_id($id_rute)
    {
        return $this->db->get_where('rute_jadwal', ['id' => $id_rute])->row();
    }

    // Fungsi untuk mengambil tiket khusus milik user yang sedang login
    public function get_tiket_user($id_user)
    {
        // Menggabungkan tabel transaksi dan rute_jadwal
        $this->db->select('transaksi_tiket.*, rute_jadwal.titik_asal, rute_jadwal.titik_tujuan, rute_jadwal.jam_berangkat, rute_jadwal.jam_tiba');
        $this->db->from('transaksi_tiket');
        $this->db->join('rute_jadwal', 'rute_jadwal.id = transaksi_tiket.rute_id');
        $this->db->where('transaksi_tiket.user_id', $id_user);
        $this->db->order_by('transaksi_tiket.tanggal_transaksi', 'DESC'); // Urutkan dari yang terbaru
        
        return $this->db->get()->result();
    }
}