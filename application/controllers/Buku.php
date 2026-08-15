<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku extends Auth_Controller
{
    private $per_page = 5; // jumlah data per halaman

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Buku_model');
    }

    // GET /buku  atau  /buku/index/<offset>
    // Fitur: Read + Searching + Pagination
    public function index($offset = 0)
    {
        $keyword = $this->input->get('keyword', TRUE);
        $keyword = $keyword ? trim($keyword) : '';

        $total_rows = $this->Buku_model->count_all($keyword);

        $config = [
            'base_url'          => site_url('buku/index'),
            'total_rows'        => $total_rows,
            'per_page'          => $this->per_page,
            'uri_segment'       => 3,
            'use_page_numbers'  => TRUE,
            'full_tag_open'     => '<ul class="pagination">',
            'full_tag_close'    => '</ul>',
            'first_tag_open'    => '<li class="page-item">',
            'first_tag_close'   => '</li>',
            'last_tag_open'     => '<li class="page-item">',
            'last_tag_close'    => '</li>',
            'next_tag_open'     => '<li class="page-item">',
            'next_tag_close'    => '</li>',
            'prev_tag_open'     => '<li class="page-item">',
            'prev_tag_close'    => '</li>',
            'cur_tag_open'      => '<li class="page-item active"><span class="page-link">',
            'cur_tag_close'     => '</span></li>',
            'num_tag_open'      => '<li class="page-item">',
            'num_tag_close'     => '</li>',
            'attributes'        => ['class' => 'page-link'],
        ];

        // Sertakan keyword pada query string link pagination
        if ($keyword !== '') {
            $config['suffix'] = '?keyword=' . urlencode($keyword);
        }

        $this->pagination->initialize($config);

        // use_page_numbers -> offset yg dibutuhkan model = (page-1)*per_page
        $page = ($offset > 0) ? $offset : 1;
        $real_offset = ($page - 1) * $this->per_page;

        $data['buku_list']  = $this->Buku_model->get_paged($this->per_page, $real_offset, $keyword);
        $data['pagination'] = $this->pagination->create_links();
        $data['keyword']    = $keyword;
        $data['total_rows'] = $total_rows;
        $data['user']       = $this->user;

        $this->load->view('buku/index', $data);
    }

    // GET /buku/create -> tampilkan form tambah
    public function create()
    {
        $data['user'] = $this->user;
        $this->load->view('buku/create', $data);
    }

    // POST /buku/store -> simpan data baru (Create)
    public function store()
    {
        $this->_validate();

        if ($this->form_validation->run() === FALSE) {
            $data['user'] = $this->user;
            $this->load->view('buku/create', $data);
            return;
        }

        $data = [
            'judul'        => $this->input->post('judul', TRUE),
            'penulis'      => $this->input->post('penulis', TRUE),
            'penerbit'     => $this->input->post('penerbit', TRUE),
            'tahun_terbit' => $this->input->post('tahun_terbit', TRUE),
            'kategori'     => $this->input->post('kategori', TRUE),
            'stok'         => (int) $this->input->post('stok', TRUE),
            'sinopsis'     => $this->input->post('sinopsis', TRUE),
        ];

        $this->Buku_model->insert($data);
        $this->session->set_flashdata('success', 'Buku berhasil ditambahkan.');
        redirect('buku');
    }

    // GET /buku/edit/<id> -> tampilkan form edit (Update - step 1)
    public function edit($id)
    {
        $buku = $this->Buku_model->get_by_id($id);

        if (!$buku) {
            $this->session->set_flashdata('error', 'Data buku tidak ditemukan.');
            redirect('buku');
        }

        $data['buku'] = $buku;
        $data['user'] = $this->user;
        $this->load->view('buku/edit', $data);
    }

    // POST /buku/update/<id> -> proses update (Update - step 2)
    public function update($id)
    {
        $buku = $this->Buku_model->get_by_id($id);
        if (!$buku) {
            $this->session->set_flashdata('error', 'Data buku tidak ditemukan.');
            redirect('buku');
        }

        $this->_validate();

        if ($this->form_validation->run() === FALSE) {
            $data['buku'] = $buku;
            $data['user'] = $this->user;
            $this->load->view('buku/edit', $data);
            return;
        }

        $data = [
            'judul'        => $this->input->post('judul', TRUE),
            'penulis'      => $this->input->post('penulis', TRUE),
            'penerbit'     => $this->input->post('penerbit', TRUE),
            'tahun_terbit' => $this->input->post('tahun_terbit', TRUE),
            'kategori'     => $this->input->post('kategori', TRUE),
            'stok'         => (int) $this->input->post('stok', TRUE),
            'sinopsis'     => $this->input->post('sinopsis', TRUE),
        ];

        $this->Buku_model->update($id, $data);
        $this->session->set_flashdata('success', 'Buku berhasil diperbarui.');
        redirect('buku');
    }

    // GET /buku/delete/<id> -> hapus data (Delete)
    public function delete($id)
    {
        $buku = $this->Buku_model->get_by_id($id);

        if (!$buku) {
            $this->session->set_flashdata('error', 'Data buku tidak ditemukan.');
            redirect('buku');
        }

        $this->Buku_model->delete($id);
        $this->session->set_flashdata('success', 'Buku berhasil dihapus.');
        redirect('buku');
    }

    // Aturan validasi form (dipakai create & update)
    private function _validate()
    {
        $this->form_validation->set_rules('judul', 'Judul', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('penulis', 'Penulis', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('penerbit', 'Penerbit', 'trim|max_length[100]');
        $this->form_validation->set_rules('tahun_terbit', 'Tahun Terbit', 'trim|exact_length[4]|numeric');
        $this->form_validation->set_rules('kategori', 'Kategori', 'trim|max_length[50]');
        $this->form_validation->set_rules('stok', 'Stok', 'required|numeric|greater_than_equal_to[0]');
    }
}
