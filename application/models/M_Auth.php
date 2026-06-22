<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Auth extends CI_Model { // <-- Pastikan namanya M_Auth bukan M_auth atau m_auth

    public function cek_login($email, $password)
    {
        $this->db->where('email', $email);
        $this->db->where('password', $password);
        return $this->db->get('users');
    }

    public function tambah_user($data)
    {
        return $this->db->insert('users', $data);
    }
}