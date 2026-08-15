<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth_Controller
 * Semua controller yang butuh login (session aktif) meng-extend controller ini.
 */
class Auth_Controller extends CI_Controller
{
    protected $user;

    public function __construct()
    {
        parent::__construct();

        // Cek session login. Jika belum login, redirect ke halaman login.
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('auth');
        }

        $this->user = [
            'id'       => $this->session->userdata('user_id'),
            'username' => $this->session->userdata('username'),
            'nama'     => $this->session->userdata('nama_lengkap'),
        ];
    }
}
