<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_termination_reason extends CI_Model
{
    protected $table = 'termination_reasons';

    public function __construct()
    {
        parent::__construct();
        $this->db_tds = $this->load->database('db_tds', TRUE);
    }

    public function get_all()
    {
        $sql = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL ORDER BY name ASC";
        return $this->db_tds->query($sql)->result_array();
    }

    public function find_by_uuid($uuid)
    {
        $sql = "SELECT * FROM {$this->table} WHERE uuid = ? AND deleted_at IS NULL LIMIT 1";
        return $this->db_tds->query($sql, [$uuid])->row_array();
    }

    public function create($data)
    {
        $uuid = isset($data['uuid']) && !empty($data['uuid']) ? $data['uuid'] : $this->db_tds->query("SELECT UUID() as u")->row()->u;
        $sql = "INSERT INTO {$this->table} (uuid, name, description, status, created_by) VALUES (?, ?, ?, ?, ?)";
        $this->db_tds->query($sql, [
            $uuid,
            $data['name'],
            $data['description'] ?? null,
            $data['status'] ?? '1',
            $data['created_by'] ?? 'SYSTEM'
        ]);
        return $uuid;
    }

    public function update($uuid, $data)
    {
        $sql = "UPDATE {$this->table} SET name = ?, description = ?, status = ?, updated_by = ? WHERE uuid = ?";
        return $this->db_tds->query($sql, [
            $data['name'],
            $data['description'] ?? null,
            $data['status'] ?? '1',
            $data['updated_by'] ?? 'SYSTEM',
            $uuid
        ]);
    }

    public function delete($uuid, $user = 'SYSTEM')
    {
        $sql = "UPDATE {$this->table} SET deleted_at = NOW(), deleted_by = ? WHERE uuid = ?";
        return $this->db_tds->query($sql, [$user, $uuid]);
    }
}
