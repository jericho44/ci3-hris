<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Db_test extends CI_Controller
{
    public function index()
    {
        echo "PHP_VERSION: " . PHP_VERSION . "<br>\n";
        echo "Loaded php.ini: " . php_ini_loaded_file() . "<br>\n";
        echo "mysqli loaded: " . (extension_loaded('mysqli') ? 'YES' : 'NO') . "<br>\n";
        echo "pdo_oci loaded: " . (extension_loaded('pdo_oci') ? 'YES' : 'NO') . "<br>\n";
        exit;
    }
}
