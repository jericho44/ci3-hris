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
		$this->load->model('organisasi/M_organization', 'm_organization');
		$this->load->model('perusahaan/M_company', 'm_company');
	}

	public function index()
	{
		$data['controller_route'] = 'jabatan';
		$data['levels'] = $this->m_job_level->get_all(500);
		$data['jobs'] = $this->m_job->get_all(500);
		$data['requirements'] = $this->m_job_requirement->get_all(500);
		$data['organizations'] = $this->m_organization->get_all(500);
		$data['companies'] = $this->m_company->get_all(500);

		templates('jabatan_index', $data);
	}

	public function save_job()
	{
		$is_edit = $this->input->post('is_edit');
		$kode = $this->input->post('kode_jabatan');
		$data = [
			'nama_jabatan'        => $this->input->post('nama_jabatan'),
			'kode_level_jabatan'  => $this->input->post('kode_level_jabatan') ?: null,
			'kode_jabatan_atasan' => $this->input->post('kode_jabatan_atasan') ?: null,
			'kode_org'            => $this->input->post('kode_org') ?: null,
			'kode_perusahaan'     => $this->input->post('kode_perusahaan') ?: null,
			'kode_eselon'         => $this->input->post('kode_eselon') ?: null,
			'jumlah_posisi'       => $this->input->post('jumlah_posisi') ?: null,
		];

		if (empty($kode) || empty($data['nama_jabatan'])) {
			echo json_encode(['success' => false, 'message' => 'Kode Jabatan dan Nama Jabatan wajib diisi.']);
			return;
		}

		if ($is_edit == '1') {
			$data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_job->update($kode, $data);
			echo json_encode(['success' => true, 'message' => 'Data Jabatan berhasil diperbarui.']);
		} else {
			$exists = $this->m_job->find_by_code($kode);
			if ($exists) {
				echo json_encode(['success' => false, 'message' => 'Kode Jabatan sudah terdaftar.']);
				return;
			}
			$data['kode_jabatan'] = $kode;
			$data['created_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_job->create($data);
			echo json_encode(['success' => true, 'message' => 'Data Jabatan berhasil ditambahkan.']);
		}
	}

	public function save_level()
	{
		$is_edit = $this->input->post('is_edit');
		$kode = $this->input->post('kode_level_jabatan');
		$data = [
			'nama_level_jabatan' => $this->input->post('nama_level_jabatan'),
		];

		if (empty($kode) || empty($data['nama_level_jabatan'])) {
			echo json_encode(['success' => false, 'message' => 'Kode Level dan Nama Level wajib diisi.']);
			return;
		}

		if ($is_edit == '1') {
			$data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_job_level->update($kode, $data);
			echo json_encode(['success' => true, 'message' => 'Data Level Jabatan berhasil diperbarui.']);
		} else {
			$exists = $this->m_job_level->find_by_code($kode);
			if ($exists) {
				echo json_encode(['success' => false, 'message' => 'Kode Level Jabatan sudah terdaftar.']);
				return;
			}
			$data['kode_level_jabatan'] = $kode;
			$data['created_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_job_level->create($data);
			echo json_encode(['success' => true, 'message' => 'Data Level Jabatan berhasil ditambahkan.']);
		}
	}

	public function save_requirement()
	{
		$is_edit = $this->input->post('is_edit');
		$kode = $this->input->post('kode_persyaratan');
		$data = [
			'nama_persyaratan' => $this->input->post('nama_persyaratan'),
		];

		if (empty($kode) || empty($data['nama_persyaratan'])) {
			echo json_encode(['success' => false, 'message' => 'Kode Persyaratan dan Nama Persyaratan wajib diisi.']);
			return;
		}

		if ($is_edit == '1') {
			$data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_job_requirement->update($kode, $data);
			echo json_encode(['success' => true, 'message' => 'Data Persyaratan Jabatan berhasil diperbarui.']);
		} else {
			$exists = $this->m_job_requirement->find_by_code($kode);
			if ($exists) {
				echo json_encode(['success' => false, 'message' => 'Kode Persyaratan Jabatan sudah terdaftar.']);
				return;
			}
			$data['kode_persyaratan'] = $kode;
			$data['created_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_job_requirement->create($data);
			echo json_encode(['success' => true, 'message' => 'Data Persyaratan Jabatan berhasil ditambahkan.']);
		}
	}
}
