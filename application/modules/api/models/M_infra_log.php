<?php
class M_infra_log extends CI_Model
{
  private $infra_log;

  public function __construct()
  {
    parent::__construct();
    $this->infra_log = $this->load->database('db_tds', TRUE);
  }

  public function get_all()
  {
    $query = "SELECT *
    FROM infra_log
    WHERE hari >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    ORDER BY hari DESC, jam DESC";

    return $this->infra_log->query($query)->result_array();
  }

  public function insert($data)
  {
    $this->infra_log->insert('infra_log', $data);
    return $this->infra_log->insert_id();
  }
}
