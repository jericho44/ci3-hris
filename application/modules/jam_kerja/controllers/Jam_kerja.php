<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jam_kerja extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();

        $this->load->model('jam_kerja/M_work_hour',         'm_work_hour');
        $this->load->model('jam_kerja/M_special_work_hour', 'm_special_work_hour');
        $this->load->model('jam_kerja/M_calendar_holiday',   'm_calendar_holiday');
    }

    public function index()
    {
        $data['controller_route']   = 'jam_kerja';
        $data['work_hours']         = $this->m_work_hour->get_all();
        $data['special_work_hours'] = $this->m_special_work_hour->get_all();
        $data['calendar_holidays']  = $this->m_calendar_holiday->get_all();

        templates('jam_kerja_index', $data);
    }
}
