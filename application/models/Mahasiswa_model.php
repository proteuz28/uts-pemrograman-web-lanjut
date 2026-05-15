<?php
class Mahasiswa_model extends CI_Model
{
    public function getData()
    {
        return $this->db->get('mahasiswa')->result();
    }

    public function simpan($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }
}