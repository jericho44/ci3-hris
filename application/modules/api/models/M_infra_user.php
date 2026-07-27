<?php
class M_infra_user extends CI_Model
{
  private $infra_log;

  public function __construct()
  {
    parent::__construct();
    $this->infra_log = $this->load->database('db_tds', TRUE);
  }

  public function checkUser($username)
  {
    $result = [
      'is_user_exist' => false,
      'is_valid' => false,
      'data_user' => [],
    ];

    $sql = "SELECT *
						from `infra_user` u
						where u.username_user = '{$username}'";

    $get_user = $this->infra_log->query($sql)->result_array();

    if (count($get_user) > 0) {
      $result['is_valid'] = true;
      $result['is_user_exist'] = true;
      $result['data_user'] = $get_user[0];
    }

    return $result;
  }
}
