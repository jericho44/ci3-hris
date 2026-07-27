<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Status extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();

        $this->load->model('status/M_employee_status', 'm_employee_status');
        $this->load->model('status/M_marital_status',  'm_marital_status');
        $this->load->model('status/M_payroll_status',  'm_payroll_status');
    }

    public function index()
    {
        $data['controller_route']  = 'status';
        $data['employee_statuses'] = $this->m_employee_status->get_all();
        $data['marital_statuses']  = $this->m_marital_status->get_all();
        $data['payroll_statuses']  = $this->m_payroll_status->get_all();

        templates('status_index', $data);
    }
}
