<?php

class Transaction_controller extends API_Controller
{
  private $infa_log;

  public function __construct()
  {
    parent::__construct();

    $this->infa_log = $this->load->database('db_tds', TRUE);

    $this->load->model('M_infra_log', 'm_infra_log');
  }

  public function index()
  {
    $data = $this->m_infra_log->get_all();

    $this->load->library('resources/InfraLogResource');
    return $this->json(true, 'Success', InfraLogResource::collection($data));
  }

  public function store()
  {
    $user = $this->user;

    if (!$user) {
      return $this->json(false, 'Unauthorized', []);
    }

    $input = json_decode(file_get_contents('php://input'), true);

    $this->infa_log->trans_start();

    $insert_id = $this->m_infra_log->insert([
      'hari'  => date('Y-m-d'),
      'jam'  => date('H:i:s'),
      'temperatur' => isset($input['temperatur']) ? $input['temperatur'] : null,
      'humidity' => isset($input['humidity']) ? $input['humidity'] : null,
      'nama_karyawan' => $user['username'],
      'lantai' => $input['lantai'],
    ]);

    $this->infa_log->trans_complete();

    if ($this->infa_log->trans_status() === FALSE) {
      return $this->json(false, 'Gagal menyimpan data', []);
    }

    return $this->json(true, 'Data berhasil disimpan', [
      'id' => $insert_id
    ]);
  }
}
