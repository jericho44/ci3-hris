<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_item extends CI_Model
{
    protected $table = 'items';

    public function __construct()
    {
        parent::__construct();
        $this->db_tds = $this->load->database('db_tds', TRUE);
    }

    public function get_all_active()
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = '1' ORDER BY type ASC, id ASC";
        return $this->db_tds->query($sql)->result_array();
    }

    public function find_by_route($controller, $method = 'index')
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE controller = ? AND method = ? AND status = '1' 
                LIMIT 1";
        return $this->db_tds->query($sql, [$controller, $method])->row_array();
    }
}
