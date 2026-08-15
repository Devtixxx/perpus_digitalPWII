<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    // GET /auth  -> tampilkan form login
    public function index()
    {
        // Jika sudah login, langsung ke halaman buku
        if ($this->session->userdata('logged_in')) {
            redirect('buku');
        }

        $this->load->view('auth/login');
    }

    // POST /auth/login -> proses login
    public function login()
    {
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        $user = $this->User_model->verify_login($username, $password);

        if ($user) {
            // Set session setelah login berhasil
            $session_data = [
                'user_id'      => $user->id,
                'username'     => $user->username,
                'nama_lengkap' => $user->nama_lengkap,
                'logged_in'    => TRUE,
            ];
            $this->session->set_userdata($session_data);

            redirect('buku');
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah.');
            redirect('auth');
        }
    }

    // GET /auth/logout -> hapus session
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
