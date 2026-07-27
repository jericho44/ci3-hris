<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('dd')) {
    function dd($data = null)
    {
        echo '<pre style="
            background:#111;
            color:#0f0;
            padding:15px;
            font-size:13px;
            border-radius:4px;
            overflow:auto;
        ">';
            print_r($data);
        echo '</pre>';
        die;
    }
}


if ( ! function_exists('dump')) {
    function dump($data = null)
    {
        echo '<pre style="
            background:#111;
            color:#0f0;
            padding:15px;
            font-size:13px;
            border-radius:4px;
            overflow:auto;
        ">';
            print_r($data);
        echo '</pre>';
    }
}
