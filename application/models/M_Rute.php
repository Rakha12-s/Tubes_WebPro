<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Rute extends CI_Model {

    public function get_semua_rute() {
        return $this->db->get('rute_jadwal')->result();
    }

    // Ambil 1 data berdasarkan ID
    public function get_by_id($id) {
        return $this->db->get_where('rute_jadwal', ['id' => $id])->row();
    }

    // CREATE
    public function insert_rute($data) {
        $this->db->insert('rute_jadwal', $data);
    }

    // UPDATE
    public function update_rute($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('rute_jadwal', $data);
    }

    // DELETE
    public function delete_rute($id) {
        $this->db->where('id', $id);
        $this->db->delete('rute_jadwal');
    }
}