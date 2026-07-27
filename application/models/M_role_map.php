<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_role_map extends CI_Model
{
    protected $table = 'role_maps';

    public function __construct()
    {
        parent::__construct();
        $this->db_tds = $this->load->database('db_tds', TRUE);
    }

    public function find_role_by_jabatan($kodejabatan)
    {
        $sql = "SELECT role_id FROM {$this->table} 
                WHERE kodejabatan = ? 
                LIMIT 1";
        $row = $this->db_tds->query($sql, [$kodejabatan])->row_array();
        return $row ? (int) $row['role_id'] : null;
    }
}
