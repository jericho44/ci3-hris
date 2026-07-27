<?php defined('BASEPATH') OR exit('No direct script access allowed');

class submitInfraLog extends CI_Controller {
    public $db_tds;

    public function __construct()
    {
        parent::__construct();
        // intentionally do NOT enforce login here so this endpoint is public
        $this->db_tds = $this->load->database('db_tds', TRUE);

        // Use relative asset paths here; view will resolve with base_url()
        $this->styles = [
            'assets/css/navbar.css',
            'assets/css/bootstrap.min.css',
            'assets/css/dashboard.css',
            'assets/css/template.css',
        ];

        $this->scripts = [
            'assets/js/jquery.js',
            'assets/js/script.js',
            'assets/js/dashboard/dashboard.js',
        ];
    }

    /**
     * Show insert form for infra log.
     * Accessible without login. If ?server=atas -> lantai=6, if ?server=bawah -> lantai=1.
     */
    public function index()
    {

        //ambil data dari form
        $data = $this->input->post();

        $row = [
            'hari' => isset($data['hari']) ? $data['hari'] : date('Y-m-d'),
            'jam' => isset($data['jam']) ? $data['jam'] : date('H:i:s'),
            'temperatur' => isset($data['temperatur']) ? $data['temperatur'] : null,
            'humidity' => isset($data['humidity']) ? $data['humidity'] : null,
            'nama_karyawan' => isset($data['nama_karyawan']) ? $data['nama_karyawan'] : null,
            'lantai' => isset($data['lantai']) ? $data['lantai'] : null,
        ];

        // print_r($row);die;

        // insert into infra_log
        try {
            $result = $this->db_tds->insert('infra_log', $row);
            // $this->db_tds->insert('infra_log', $row);
            // echo json_encode(['success' => $row]);
            if ($result) {
                $insert_id = $this->db_tds->insert_id();
                 echo json_encode([
                    'status' => true,
                    'message' => 'Data infra berhasil disimpan'
                ]);
            } else {
                $db_error = $this->db_tds->error();
                 echo json_encode([
                    'status' => false,
                    'message' => $db_error['message']
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

}
