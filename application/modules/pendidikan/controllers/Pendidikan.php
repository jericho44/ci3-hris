<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pendidikan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();

        $this->load->model('pendidikan/M_education_institution', 'm_education_institution');
        $this->load->model('pendidikan/M_education_level',       'm_education_level');
        $this->load->model('pendidikan/M_education_major',       'm_education_major');
        $this->load->model('pendidikan/M_education_faculty',     'm_education_faculty');
        $this->load->model('pendidikan/M_education_title',       'm_education_title');
    }

    public function index()
    {
        $data['controller_route']       = 'pendidikan';
        $data['education_institutions'] = $this->m_education_institution->get_all();
        $data['education_levels']       = $this->m_education_level->get_all();
        $data['education_majors']       = $this->m_education_major->get_all();
        $data['education_faculties']     = $this->m_education_faculty->get_all();
        $data['education_titles']       = $this->m_education_title->get_all();

        templates('pendidikan_index', $data);
    }
}
