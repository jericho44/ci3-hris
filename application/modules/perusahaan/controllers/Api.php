<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/API_Controller.php';

class Api extends API_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('perusahaan/M_business_entity', 'm_business_entity');
        $this->load->model('perusahaan/M_company',         'm_company');

        $this->load->library('BusinessEntityResource');
        $this->load->library('CompanyResource');
    }

    /**
     * GET /perusahaan/api/business_entities
     */
    public function business_entities()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_business_entity->get_all($limit, $offset);
        return $this->json(true, 'Success', BusinessEntityResource::collection($data));
    }

    /**
     * GET /perusahaan/api/companies
     */
    public function companies()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_company->get_all($limit, $offset);
        return $this->json(true, 'Success', CompanyResource::collection($data));
    }
}
