<?php defined('BASEPATH') OR exit('No direct script access allowed');

class InsertInfraLog extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // intentionally do NOT enforce login here so this endpoint is public

        // Use relative asset paths here; view will resolve with base_url()
         $this->styles = [
            asset_url('assets/css/bootstrap.min.css'),
            asset_url('assets/css/master_user.css'),
            asset_url('assets/css/css-loader.css'),
            asset_url('assets/css/navbar.css'),
            asset_url('assets/css/toastr.min.css'),
            asset_url('assets/css/template.css'),
        ];

        $this->scripts = [
            asset_url('assets/js/jquery.js'), 
            asset_url('assets/js/bootstrap.bundle.min.js'), 
            asset_url('assets/js/toastr.js'), 
            asset_url('assets/js/message.js'),
            asset_url('assets/js/script.js'),
            asset_url('assets/js/bootbox.all.min.js'),
            asset_url('assets/js/dashboard/dashboard.js'),
        ];
    }

    /**
     * Show insert form for infra log.
     * Accessible without login. If ?server=atas -> lantai=6, if ?server=bawah -> lantai=1.
     */
    public function index()
    {
        $server = $this->input->get('server', TRUE);


        // masukkan css dan js jika perlu
        $data['styles'] = $this->styles;
        $data['scripts'] = $this->scripts;

        if ($server === 'atas') {
            $lantai = 6;
        } elseif ($server === 'bawah') {
            $lantai = 1;
        } else {
            $lantai = '';
        }

        // append other data without overwriting styles/scripts
        $data['lantai']  = $lantai;
        $data['tanggal'] = date('Y-m-d');
        $data['waktu']   = date('H:i');

        // render the full page (not popup) using a view under views/log_infra/
        // print_r();die;
         $this->load->view('log_infra/insert_infra_log', $data);
        // $this->load->view('log_infra/insert_infra_log', $data);
    }

}
