<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_organization extends CI_Model
{
	protected $table = 'organizations';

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
		$sql = "SELECT * FROM {$this->table} WHERE kode_org = ? LIMIT 1";
		return $this->db->query($sql, [$code])->row_array();
	}

	public function create($data)
	{
		$sql = "INSERT INTO {$this->table}
                    (kode_org, nama_org, kode_induk_org, kode_level_org, struktur_so_pdf)
                VALUES (?, ?, ?, ?, ?)";
		$this->db->query($sql, [
			$data['kode_org'],
			$data['nama_org'],
			$data['kode_induk_org'] ?? null,
			$data['kode_level_org'] ?? null,
			$data['struktur_so_pdf'] ?? null,
		]);
		return $this->db->insert_id();
	}

	public function update($code, $data)
	{
		$sql = "UPDATE {$this->table}
                SET nama_org = ?, kode_induk_org = ?, kode_level_org = ?,
                    struktur_so_pdf = ?
                WHERE kode_org = ?";
		return $this->db->query($sql, [
			$data['nama_org'],
			$data['kode_induk_org'] ?? null,
			$data['kode_level_org'] ?? null,
			$data['struktur_so_pdf'] ?? null,
			$code,
		]);
	}

	public function delete($id, $user_by = 'SYSTEM')
	{
		$sql = "UPDATE {$this->table} SET deleted_by = ?, deleted_at = ? WHERE id = ?";
		return $this->db->query($sql, [$user_by, date('Y-m-d H:i:s'), (int)$id]);
	}
}
