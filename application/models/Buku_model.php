<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_model extends CI_Model
{
    protected $table = 'buku';

    // Terapkan filter pencarian (dipakai bersama oleh count & get)
    private function apply_search($keyword = '')
    {
        if ($keyword !== '') {
            $this->db->group_start();
            $this->db->like('judul', $keyword);
            $this->db->or_like('penulis', $keyword);
            $this->db->or_like('penerbit', $keyword);
            $this->db->or_like('kategori', $keyword);
            $this->db->group_end();
        }
    }

    // Hitung total baris (untuk pagination)
    public function count_all($keyword = '')
    {
        $this->apply_search($keyword);
        return $this->db->count_all_results($this->table);
    }

    // Ambil data dengan limit/offset (untuk pagination) + pencarian
    public function get_paged($limit, $offset, $keyword = '')
    {
        $this->apply_search($keyword);
        $this->db->order_by('judul', 'ASC');
        $this->db->limit($limit, $offset);
        return $this->db->get($this->table)->result();
    }

    // Ambil satu buku berdasarkan id
    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    // Create
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Update
    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // Delete
    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}
