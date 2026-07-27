<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lokasi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();

        $this->load->model('lokasi/M_country',       'm_country');
        $this->load->model('lokasi/M_province',      'm_province');
        $this->load->model('lokasi/M_city',          'm_city');
        $this->load->model('lokasi/M_district',      'm_district');
        $this->load->model('lokasi/M_subdistrict',   'm_subdistrict');
        $this->load->model('lokasi/M_work_location', 'm_work_location');
        $this->load->model('lokasi/M_tax_office',    'm_tax_office');
    }

    public function index()
    {
        $data['controller_route'] = 'lokasi';
        $data['countries']        = $this->m_country->get_all(500);
        $data['provinces']        = $this->m_province->get_all(500);
        $data['cities']           = $this->m_city->get_all(100);
        $data['districts']        = $this->m_district->get_all(100);
        $data['subdistricts']     = $this->m_subdistrict->get_all(100);
        $data['work_locations']   = $this->m_work_location->get_all();
        $data['tax_offices']      = $this->m_tax_office->get_all();

        templates('lokasi_index', $data);
    }
}
