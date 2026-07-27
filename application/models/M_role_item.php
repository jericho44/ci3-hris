<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_role_item extends CI_Model
{
	protected $table = 'role_items';

	public function __construct()
	{
		parent::__construct();
		$this->db_tds = $this->load->database('db_tds', TRUE);
	}

	/**
	 * Get permission matrix for a specific role.
	 * Joins with items to fetch the route mappings.
	 */
	public function get_permissions_by_role($role_id)
	{
		$sql = "SELECT ri.*, i.controller, i.method, i.alias, i.type, i.is_menu, i.icon
                FROM {$this->table} ri
                JOIN items i ON ri.item_id = i.id
                WHERE ri.role_id = ? AND i.status = 'A'";
		return $this->db_tds->query($sql, [(int)$role_id])->result_array();
	}
}
