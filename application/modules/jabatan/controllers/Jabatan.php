<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jabatan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();
		$this->load->model('jabatan/M_job_level', 'm_job_level');
		$this->load->model('jabatan/M_job', 'm_job');
		$this->load->model('jabatan/M_job_requirement', 'm_job_requirement');
	}

	public function index()
	{
		$data['controller_route'] = 'jabatan';
		$data['levels'] = $this->m_job_level->get_all();
		$data['jobs'] = $this->m_job->get_all();
		$data['requirements'] = $this->m_job_requirement->get_all();

		templates('jabatan_index', $data);
	}
}
