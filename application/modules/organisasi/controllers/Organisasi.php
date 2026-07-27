<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Organisasi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('organisasi/M_org_level', 'm_org_level');
        $this->load->model('organisasi/M_organization', 'm_organization');
        $this->load->model('organisasi/M_cost_center', 'm_cost_center');
    }

    public function index()
    {
        $data['controller_route'] = 'organisasi';
        $data['levels'] = $this->m_org_level->get_all();
        $data['organizations'] = $this->m_organization->get_all();
        $data['cost_centers'] = $this->m_cost_center->get_all();

        templates('organisasi_index', $data);
    }
}
