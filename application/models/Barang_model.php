<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_model extends CI_Model {

    private $table = 'barang';

    public function get_all($keyword = null, $status = null)
    {
        if ($keyword) { $this->db->like('nama_barang', $keyword); }
        if ($status)  { $this->db->where('status', $status); }
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id_barang' => $id])->row();
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id_barang', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, ['id_barang' => $id]);
    }

    // BARU: hitung barang berdasarkan status (untuk kotak statistik di beranda)
    public function count_status($status)
    {
        return $this->db->where('status', $status)->count_all_results($this->table);
    }

    // BARU: ambil beberapa barang terbaru (untuk kartu dan daftar di beranda)
    public function terbaru($n = 4)
    {
        return $this->db->order_by('tanggal', 'DESC')
                        ->order_by('id_barang', 'DESC')
                        ->limit($n)->get($this->table)->result();
    }
}