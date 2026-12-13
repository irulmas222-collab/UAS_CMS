<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
    }

    public function index()
    {
        $keyword = $this->input->get('keyword', TRUE);
        $status  = $this->input->get('status', TRUE);

        $data['title']   = 'Daftar Barang';
        $data['barang']  = $this->Barang_model->get_all($keyword, $status);
        $data['keyword'] = $keyword;
        $data['status']  = $status;

        $this->load->view('templates/header', $data);
        $this->load->view('barang/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->_rules();

        if ($this->form_validation->run() === FALSE) {
            $this->_form('Tambah Barang', 'barang/tambah', NULL);
        } else {
            $this->Barang_model->insert($this->_input_data());
            $this->session->set_flashdata('sukses', 'Data berhasil ditambahkan.');
            redirect('barang');
        }
    }

    public function edit($id)
    {
        $barang = $this->Barang_model->get_by_id($id);
        if (!$barang) { show_404(); }

        $this->_rules();

        if ($this->form_validation->run() === FALSE) {
            $this->_form('Edit Barang', 'barang/edit/' . $id, $barang);
        } else {
            $this->Barang_model->update($id, $this->_input_data());
            $this->session->set_flashdata('sukses', 'Data berhasil diubah.');
            redirect('barang');
        }
    }

    public function hapus($id)
    {
        if ($this->input->method() !== 'post') { show_404(); }

        $this->Barang_model->delete($id);
        $this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
        redirect('barang');
    }

    private function _rules()
    {
        $this->form_validation->set_rules('nama_barang', 'Nama barang', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('lokasi', 'Lokasi', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[Hilang,Ditemukan,Sudah Dikembalikan]');
        $this->form_validation->set_message('required', '{field} wajib diisi.');
    }

    private function _input_data()
    {
        return [
            'nama_barang' => $this->input->post('nama_barang', TRUE),
            'lokasi'      => $this->input->post('lokasi', TRUE),
            'tanggal'     => $this->input->post('tanggal', TRUE),
            'deskripsi'   => $this->input->post('deskripsi', TRUE),
            'status'      => $this->input->post('status', TRUE),
        ];
    }

    private function _form($title, $action, $barang)
    {
        $data['title']  = $title;
        $data['action'] = $action;
        $data['barang'] = $barang;
        $this->load->view('templates/header', $data);
        $this->load->view('barang/form', $data);
        $this->load->view('templates/footer');
    }
}