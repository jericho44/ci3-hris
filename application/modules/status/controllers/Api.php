<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/API_Controller.php';

class Api extends API_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('status/M_employee_status', 'm_employee_status');
        $this->load->model('status/M_marital_status',  'm_marital_status');
        $this->load->model('status/M_payroll_status',  'm_payroll_status');

        $this->load->library('EmployeeStatusResource');
        $this->load->library('MaritalStatusResource');
        $this->load->library('PayrollStatusResource');
    }

    /**
     * GET /status/api/employee_statuses
     */
    public function employee_statuses()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_employee_status->get_all($limit, $offset);
        return $this->json(true, 'Success', EmployeeStatusResource::collection($data));
    }

    /**
     * GET /status/api/marital_statuses
     */
    public function marital_statuses()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_marital_status->get_all($limit, $offset);
        return $this->json(true, 'Success', MaritalStatusResource::collection($data));
    }

    /**
     * GET /status/api/payroll_statuses
     */
    public function payroll_statuses()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_payroll_status->get_all($limit, $offset);
        return $this->json(true, 'Success', PayrollStatusResource::collection($data));
    }
}
