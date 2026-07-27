<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_job extends CI_Model
{
	protected $table = 'jobs';

	public function get_all($limit = 100, $offset = 0)
	{
		$sql = "SELECT * FROM {$this->table} LIMIT ? OFFSET ?";
		return $this->db->query($sql, [(int)$limit, (int)$offset])->result_array();
	}

	public function count_all()
	{
		$sql = "SELECT COUNT(*) AS total FROM {$this->table}";
		return (int) $this->db->query($sql)->row_array()['total'];
	}

	public function find_by_id($id)
	{
		$sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
		return $this->db->query($sql, [(int)$id])->row_array();
	}

	public function find_by_code($code)
	{
		$sql = "SELECT * FROM {$this->table} WHERE kode_jabatan = ? LIMIT 1";
		return $this->db->query($sql, [$code])->row_array();
	}

	public function create($data)
	{
		$sql = "INSERT INTO {$this->table}
                    (kode_jabatan, nama_jabatan, kode_level_jabatan, kode_jabatan_atasan, kode_org, kode_perusahaan, kode_eselon)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, [
			$data['kode_jabatan'],
			$data['nama_jabatan'],
			$data['kode_level_jabatan'] ?? null,
			$data['kode_jabatan_atasan'] ?? null,
			$data['kode_org'] ?? null,
			$data['kode_perusahaan'] ?? null,
			$data['kode_eselon'] ?? null,
		]);
		return $this->db->insert_id();
	}

	public function update($code, $data)
	{
		$sql = "UPDATE {$this->table}
                SET nama_jabatan = ?, kode_level_jabatan = ?,
                    kode_jabatan_atasan = ?, kode_org = ?, kode_perusahaan = ?, kode_eselon = ?
                WHERE kode_jabatan = ?";
		return $this->db->query($sql, [
			$data['nama_jabatan'],
			$data['kode_level_jabatan'] ?? null,
			$data['kode_jabatan_atasan'] ?? null,
			$data['kode_org'] ?? null,
			$data['kode_perusahaan'] ?? null,
			$data['kode_eselon'] ?? null,
			$code,
		]);
	}

	public function delete($id, $user_by = 'SYSTEM')
	{
		$sql = "UPDATE {$this->table} SET deleted_by = ?, deleted_at = ? WHERE id = ?";
		return $this->db->query($sql, [$user_by, date('Y-m-d H:i:s'), (int)$id]);
	}
}
