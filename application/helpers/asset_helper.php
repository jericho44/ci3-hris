<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('asset_url')) {
    function asset_url($path)
    {
        $file_path = FCPATH . $path;
        $version = file_exists($file_path) ? filemtime($file_path) : time();
        return $path . '?v=' . $version;
    }
}
