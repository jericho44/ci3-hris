<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/API_Controller.php';

class Api extends API_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('jam_kerja/M_work_hour',         'm_work_hour');
        $this->load->model('jam_kerja/M_special_work_hour', 'm_special_work_hour');
        $this->load->model('jam_kerja/M_calendar_holiday',   'm_calendar_holiday');

        $this->load->library('WorkHourResource');
        $this->load->library('SpecialWorkHourResource');
        $this->load->library('CalendarHolidayResource');
    }

    /**
     * GET /jam_kerja/api/work_hours
     */
    public function work_hours()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_work_hour->get_all($limit, $offset);
        return $this->json(true, 'Success', WorkHourResource::collection($data));
    }

    /**
     * GET /jam_kerja/api/special_work_hours
     */
    public function special_work_hours()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_special_work_hour->get_all($limit, $offset);
        return $this->json(true, 'Success', SpecialWorkHourResource::collection($data));
    }

    /**
     * GET /jam_kerja/api/calendar_holidays
     */
    public function calendar_holidays()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_calendar_holiday->get_all($limit, $offset);
        return $this->json(true, 'Success', CalendarHolidayResource::collection($data));
    }
}
