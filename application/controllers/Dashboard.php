<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
    }

    public function index()
    {
        $data['controller_route'] = 'dashboard';
        templates('dashboard_index', $data);
    }
}
