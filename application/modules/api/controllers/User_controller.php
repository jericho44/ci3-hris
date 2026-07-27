<?php

class User_controller extends API_Controller
{
  public function __construct()
  {
    parent::__construct();
  }

  public function me()
  {
    $jwtUser = $this->user;
    return $this->json(true, 'Success', $jwtUser);
  }
}
