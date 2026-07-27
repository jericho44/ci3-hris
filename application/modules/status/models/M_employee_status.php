<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_employee_status extends CI_Model
{
    protected $table = 'employee_statuses';

    public function get_all($limit = 100, $offset = 0)
    {
        $sql = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL LIMIT ? OFFSET ?";
        return $this->db->query($sql, [(int)$limit, (int)$offset])->result_array();
    }

    public function count_all()
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE deleted_at IS NULL";
        return (int) $this->db->query($sql)->row_array()['total'];
    }

    public function find_by_id($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? AND deleted_at IS NULL LIMIT 1";
        return $this->db->query($sql, [(int)$id])->row_array();
    }

    public function find_by_code($code)
    {
        $sql = "SELECT * FROM {$this->table} WHERE kode_status_karyawan = ? AND deleted_at IS NULL LIMIT 1";
        return $this->db->query($sql, [$code])->row_array();
    }

    public function create($data)
    {
        $now = date('Y-m-d H:i:s');
        $sql = "INSERT INTO {$this->table} (kode_status_karyawan, nama_status_karyawan, created_by, created_at)
                VALUES (?, ?, ?, ?)";
        $this->db->query($sql, [
            $data['kode_status_karyawan'],
            $data['nama_status_karyawan'],
            $data['created_by'] ?? null,
            $data['created_at'] ?? $now,
        ]);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table}
                SET kode_status_karyawan = ?, nama_status_karyawan = ?, updated_by = ?, updated_at = ?
                WHERE id = ?";
        return $this->db->query($sql, [
            $data['kode_status_karyawan'],
            $data['nama_status_karyawan'],
            $data['updated_by'] ?? null,
            date('Y-m-d H:i:s'),
            (int)$id,
        ]);
    }

    public function delete($id, $user_by = 'SYSTEM')
    {
        $sql = "UPDATE {$this->table} SET deleted_by = ?, deleted_at = ? WHERE id = ?";
        return $this->db->query($sql, [$user_by, date('Y-m-d H:i:s'), (int)$id]);
    }
}
