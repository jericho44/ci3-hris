<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Welcome Controller
 *
 * Default controller. Redirect sesuai status login:
 * - Jika sudah login → dashboard
 * - Jika belum login → halaman login
 */
class Welcome extends CI_Controller
{
    public function index()
    {
        if ($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
        } else {
            redirect('login');
        }
    }
}
