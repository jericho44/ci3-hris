<?php

function templates($dir, $data = array()) {
    $view = &get_instance(); 
    $view->load->view('templates/template', $data);
    $view->load->view($dir, $data);
}
