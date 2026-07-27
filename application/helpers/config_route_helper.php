<?php 

    function hak_akses($id_user, $controller_route)
    {
        $ci = &get_instance(); 
        $ci->load->database();
        
        // echo '<pre>';print_r($id_user);die; 
        if ($_SESSION['id'] != 1){

            // $sql = "SELECT uu.* 
            //         FROM flv_user uu 
            //         JOIN flv_route ur ON FIND_IN_SET(ur.id, uu.hak_akses) > 0 
            //         WHERE uu.id = ? AND ur.controller_route = ?";
            
            $sql = "SELECT uu.* 
                    FROM tds_config_route uu 
                    JOIN tds_route ur ON FIND_IN_SET(ur.id, uu.akses) > 0 
                    WHERE uu.id = ? AND ur.controller_route = ?";
            
            $result = $ci->db->query($sql, [$id_user, $controller_route])->result_array();
    
            if (empty($result)) {
                echo '<div style="text-align:center; width: 100%;"><p>Anda Tidak Punya Akses Ke Halaman Ini<p> <br> <a href="dashboard">kembali ke halaman dashboard</a></div>';
                error_reporting(0); 
                die;
            }
        }
        return true; 
    }

    function user_control($id_user, $controller_route)
    {
        $ci = &get_instance();
        $ci->load->database();
    
        if ($_SESSION['id'] != 1) {
            $sql = "SELECT * FROM tds_user_control WHERE user_id = ? AND controller_id = ?";
            $result = $ci->db->query($sql, [$id_user, $controller_route])->row_array();

            // echo '<pre>';print_r($id_user);die;
        }
    
    
        return $result ?: [];  
    }
    

?>
