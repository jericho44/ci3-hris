<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_role extends CI_Model
{
    protected $table = 'roles';

    public function __construct()
    {
        parent::__construct();
        $this->db_tds = $this->load->database('db_tds', TRUE);
    }

    public function get_all()
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = '1' ORDER BY name ASC";
        return $this->db_tds->query($sql)->result_array();
    }

    public function find_by_id($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? AND status = '1' LIMIT 1";
        return $this->db_tds->query($sql, [(int)$id])->row_array();
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (name, description, status, created_by) VALUES (?, ?, ?, ?)";
        $this->db_tds->query($sql, [
            $data['name'],
            $data['description'] ?? null,
            $data['status'] ?? '1',
            $data['created_by'] ?? null
        ]);
        return $this->db_tds->insert_id();
    }
}
