<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
    }

    public function index()
    {
        $data['title']     = 'Beranda';
        $data['total']     = $this->Barang_model->count_all();
        $data['hilang']    = $this->Barang_model->count_status('Hilang');
        $data['ditemukan'] = $this->Barang_model->count_status('Ditemukan');
        $data['kembali']   = $this->Barang_model->count_status('Sudah Dikembalikan');
        $data['terbaru']   = $this->Barang_model->terbaru(4);

        $this->load->view('templates/header', $data);
        $this->load->view('home', $data);
        $this->load->view('templates/footer');
    }
}