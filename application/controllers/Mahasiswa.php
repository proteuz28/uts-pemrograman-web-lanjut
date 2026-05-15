<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mahasiswa_model');
    }

    public function index()
    {
        $this->load->view('mahasiswa_view');
    }

    public function getData()
    {
        $data = $this->Mahasiswa_model->getData();

        echo json_encode([
            'data' => $data
        ]);
    }

    public function simpan()
    {
        $data = [
            'nama' => $this->input->post('nama'),
            'prodi' => $this->input->post('prodi')
        ];

        $this->Mahasiswa_model->simpan($data);

        echo json_encode([
            'status' => 'success'
        ]);
    }
}