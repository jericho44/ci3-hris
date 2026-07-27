<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Require base controller
require_once APPPATH . 'core/API_Controller.php';

class Api extends API_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('jabatan/M_job_level', 'm_job_level');
        $this->load->model('jabatan/M_job', 'm_job');
        $this->load->model('jabatan/M_job_requirement', 'm_job_requirement');

        $this->load->library('JobLevelResource');
        $this->load->library('JobResource');
        $this->load->library('JobRequirementResource');
    }

    /**
     * Get job levels
     */
    public function levels()
    {
        $limit = (int) ($this->input->get('limit') ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);

        $data = $this->m_job_level->get_all($limit, $offset);
        return $this->json(true, 'Success', JobLevelResource::collection($data));
    }

    /**
     * Get jobs
     */
    public function jobs()
    {
        $limit = (int) ($this->input->get('limit') ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);

        $data = $this->m_job->get_all($limit, $offset);
        return $this->json(true, 'Success', JobResource::collection($data));
    }

    /**
     * Get job requirements
     */
    public function requirements()
    {
        $limit = (int) ($this->input->get('limit') ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);

        $data = $this->m_job_requirement->get_all($limit, $offset);
        return $this->json(true, 'Success', JobRequirementResource::collection($data));
    }
}
