<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Scan extends CI_Controller {

    /**
     * Constructor
     */
    // public $dbSql;
    public $dbTimbangan;

    public function __construct()
    {
        parent::__construct();
        // $this->dbSql = $this->load->database('sqlserver',true);
        $this->dbTimbangan = $this->load->database('db_tds', TRUE);
    }

    /**************************************************************************************
     * PUBLIC FUNCTIONS
     **************************************************************************************/
    /**
     * Default
     */
    public function index()
    {
         $cek_url = isset($_GET['server']) ? $_GET['server'] : '';
        if (!empty($cek_url)) {
            $url = '/log_infra/insertInfraLog';
            // forward the server parameter so the target can decide lantai
            header('Location: ' . $url . '?server=' . rawurlencode($cek_url));
            exit;
        } else {
            echo "Rfid belum didaftarkan atau url tidak valid.";
        }
    }

    // public function checkUrl($rfid)
    // {
    //   $sql = "SELECT url FROM scan_url WHERE label = '".$rfid."' ";
    //   $db = $this->dbTimbangan->query($sql)->result_array();
    //   return $db;
    // }

}
