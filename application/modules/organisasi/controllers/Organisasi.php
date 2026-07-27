<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Organisasi extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();
		$this->load->model('organisasi/M_org_level', 'm_org_level');
		$this->load->model('organisasi/M_organization', 'm_organization');
		$this->load->model('organisasi/M_cost_center', 'm_cost_center');
	}

	public function index()
	{
		$data['controller_route'] = 'organisasi';
		$data['levels'] = $this->m_org_level->get_all(500);
		$data['organizations'] = $this->m_organization->get_all(500);
		$data['cost_centers'] = $this->m_cost_center->get_all(500);

		templates('organisasi_index', $data);
	}

	public function save_level()
	{
		$is_edit = $this->input->post('is_edit');
		$kode = $this->input->post('kode_level_org');
		$data = [
			'nama_level_org' => $this->input->post('nama_level_org'),
		];

		if (empty($kode) || empty($data['nama_level_org'])) {
			echo json_encode(['success' => false, 'message' => 'Kode Level dan Nama Level wajib diisi.']);
			return;
		}

		if ($is_edit == '1') {
			$data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_org_level->update($kode, $data);
			echo json_encode(['success' => true, 'message' => 'Data Level Organisasi berhasil diperbarui.']);
		} else {
			$exists = $this->m_org_level->find_by_code($kode);
			if ($exists) {
				echo json_encode(['success' => false, 'message' => 'Kode Level Organisasi sudah terdaftar.']);
				return;
			}
			$data['kode_level_org'] = $kode;
			$data['created_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_org_level->create($data);
			echo json_encode(['success' => true, 'message' => 'Data Level Organisasi berhasil ditambahkan.']);
		}
	}

	public function save_organization()
	{
		$is_edit = $this->input->post('is_edit');
		$kode = $this->input->post('kode_org');
		$data = [
			'nama_org'        => $this->input->post('nama_org'),
			'kode_induk_org'  => $this->input->post('kode_induk_org') ?: null,
			'kode_level_org'  => $this->input->post('kode_level_org') ?: null,
			'struktur_so_pdf' => $this->input->post('struktur_so_pdf') ?: null,
		];

		if (empty($kode) || empty($data['nama_org'])) {
			echo json_encode(['success' => false, 'message' => 'Kode Organisasi dan Nama Organisasi wajib diisi.']);
			return;
		}

		if ($is_edit == '1') {
			$data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_organization->update($kode, $data);
			echo json_encode(['success' => true, 'message' => 'Data Organisasi berhasil diperbarui.']);
		} else {
			$exists = $this->m_organization->find_by_code($kode);
			if ($exists) {
				echo json_encode(['success' => false, 'message' => 'Kode Organisasi sudah terdaftar.']);
				return;
			}
			$data['kode_org'] = $kode;
			$data['created_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_organization->create($data);
			echo json_encode(['success' => true, 'message' => 'Data Organisasi berhasil ditambahkan.']);
		}
	}

	public function save_cost_center()
	{
		$is_edit = $this->input->post('is_edit');
		$kode = $this->input->post('kode_cost_center');
		$data = [
			'nama_cost_center' => $this->input->post('nama_cost_center'),
		];

		if (empty($kode) || empty($data['nama_cost_center'])) {
			echo json_encode(['success' => false, 'message' => 'Kode Cost Center dan Nama Cost Center wajib diisi.']);
			return;
		}

		if ($is_edit == '1') {
			$data['updated_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_cost_center->update($kode, $data);
			echo json_encode(['success' => true, 'message' => 'Data Cost Center berhasil diperbarui.']);
		} else {
			$exists = $this->m_cost_center->find_by_code($kode);
			if ($exists) {
				echo json_encode(['success' => false, 'message' => 'Kode Cost Center sudah terdaftar.']);
				return;
			}
			$data['kode_cost_center'] = $kode;
			$data['created_by'] = $this->session->userdata('username') ?: 'SYSTEM';
			$this->m_cost_center->create($data);
			echo json_encode(['success' => true, 'message' => 'Data Cost Center berhasil ditambahkan.']);
		}
	}
}
