<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perusahaan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();

        $this->load->model('perusahaan/M_business_entity', 'm_business_entity');
        $this->load->model('perusahaan/M_company',         'm_company');
    }

    public function index()
    {
        $data['controller_route']  = 'perusahaan';
        $data['business_entities'] = $this->m_business_entity->get_all();
        $data['companies']         = $this->m_company->get_all();

        templates('perusahaan_index', $data);
    }
}
