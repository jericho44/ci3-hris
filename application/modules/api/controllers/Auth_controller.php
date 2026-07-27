<?php

class Auth_controller extends MX_Controller
{
  public function login()
  {
    $input = json_decode(file_get_contents('php://input'), true);

    $username = $input['username'] ?? '';

    $this->load->model('api/M_infra_user', 'm_infra_user');

    $user = $this->m_infra_user->checkUser($username);

    if (!$user['is_valid']) {
      return $this->output
        ->set_status_header(401)
        ->set_content_type('application/json')
        ->set_output(json_encode([
          'status' => false,
          'message' => 'Login gagal',
          'data' => null
        ]));
    }

    $payload = [
      'id' => $user['data_user']['id_user'],
      'username' => $user['data_user']['username_user'],
    ];

    $token = generate_jwt($payload);

    return $this->output
      ->set_content_type('application/json')
      ->set_output(json_encode([
        'status' => true,
        'message' => 'Login Successful',
        'data' => [
          'token' => $token,
          'user'  => $payload
        ]
      ]));
  }
}
