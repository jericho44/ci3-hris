<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Require base controller
require_once APPPATH . 'core/API_Controller.php';

class Api extends API_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('organisasi/M_org_level', 'm_org_level');
        $this->load->model('organisasi/M_organization', 'm_organization');
        $this->load->model('organisasi/M_cost_center', 'm_cost_center');

        $this->load->library('OrgLevelResource');
        $this->load->library('OrgResource');
        $this->load->library('CostCenterResource');
    }

    /**
     * Get org levels
     */
    public function levels()
    {
        $limit = (int) ($this->input->get('limit') ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);

        $data = $this->m_org_level->get_all($limit, $offset);
        return $this->json(true, 'Success', OrgLevelResource::collection($data));
    }

    /**
     * Get organizations
     */
    public function organizations()
    {
        $limit = (int) ($this->input->get('limit') ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);

        $data = $this->m_organization->get_all($limit, $offset);
        return $this->json(true, 'Success', OrgResource::collection($data));
    }

    /**
     * Get cost centers
     */
    public function cost_centers()
    {
        $limit = (int) ($this->input->get('limit') ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);

        $data = $this->m_cost_center->get_all($limit, $offset);
        return $this->json(true, 'Success', CostCenterResource::collection($data));
    }
}
