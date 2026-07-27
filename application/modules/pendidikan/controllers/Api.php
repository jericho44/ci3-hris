<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/API_Controller.php';

class Api extends API_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('pendidikan/M_education_institution', 'm_education_institution');
        $this->load->model('pendidikan/M_education_level',       'm_education_level');
        $this->load->model('pendidikan/M_education_major',       'm_education_major');
        $this->load->model('pendidikan/M_education_faculty',     'm_education_faculty');
        $this->load->model('pendidikan/M_education_title',       'm_education_title');

        $this->load->library('EducationInstitutionResource');
        $this->load->library('EducationLevelResource');
        $this->load->library('EducationMajorResource');
        $this->load->library('EducationFacultyResource');
        $this->load->library('EducationTitleResource');
    }

    /**
     * GET /pendidikan/api/institutions
     */
    public function institutions()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_education_institution->get_all($limit, $offset);
        return $this->json(true, 'Success', EducationInstitutionResource::collection($data));
    }

    /**
     * GET /pendidikan/api/levels
     */
    public function levels()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_education_level->get_all($limit, $offset);
        return $this->json(true, 'Success', EducationLevelResource::collection($data));
    }

    /**
     * GET /pendidikan/api/majors
     */
    public function majors()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_education_major->get_all($limit, $offset);
        return $this->json(true, 'Success', EducationMajorResource::collection($data));
    }

    /**
     * GET /pendidikan/api/faculties
     */
    public function faculties()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_education_faculty->get_all($limit, $offset);
        return $this->json(true, 'Success', EducationFacultyResource::collection($data));
    }

    /**
     * GET /pendidikan/api/titles
     */
    public function titles()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_education_title->get_all($limit, $offset);
        return $this->json(true, 'Success', EducationTitleResource::collection($data));
    }
}
