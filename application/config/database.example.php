<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| DATABASE CONNECTIVITY SETTINGS — EXAMPLE
|--------------------------------------------------------------------------
|
| Salin file ini menjadi database.php dan sesuaikan nilainya.
| JANGAN commit database.php ke repository!
|
| cp application/config/database.example.php application/config/database.php
|
*/

$active_group   = 'db_tds';
$query_builder  = TRUE;

/*
|--------------------------------------------------------------------------
| db_tds — MySQL Remote (Primary Database)
|--------------------------------------------------------------------------
*/
$db['db_tds'] = array(
    'dsn'          => '',
    'hostname'     => 'YOUR_DB_HOST',
    'username'     => 'YOUR_DB_USER',
    'password'     => 'YOUR_DB_PASS',
    'database'     => 'YOUR_DB_NAME',
    'dbdriver'     => 'mysqli',
    'dbprefix'     => '',
    'pconnect'     => FALSE,
    'db_debug'     => (ENVIRONMENT !== 'production'),
    'cache_on'     => FALSE,
    'cachedir'     => '',
    'char_set'     => 'utf8',
    'dbcollat'     => 'utf8_general_ci',
    'swap_pre'     => '',
    'encrypt'      => FALSE,
    'compress'     => FALSE,
    'stricton'     => FALSE,
    'failover'     => array(),
    'save_queries' => TRUE,
);

/*
|--------------------------------------------------------------------------
| hris — Oracle PDO (HRIS System)
|--------------------------------------------------------------------------
*/
$db['hris'] = array(
    'hostname'     => 'oci:dbname=YOUR_ORACLE_HOST/XE',
    'username'     => 'YOUR_ORACLE_USER',
    'password'     => 'YOUR_ORACLE_PASS',
    'dbdriver'     => 'pdo',
    'dbprefix'     => '',
    'pconnect'     => FALSE,
    'db_debug'     => TRUE,
    'cache_on'     => FALSE,
    'cachedir'     => '',
    'char_set'     => 'utf8',
    'dbcollat'     => 'utf8_general_ci',
    'swap_pre'     => '',
    'encrypt'      => FALSE,
    'compress'     => FALSE,
    'stricton'     => FALSE,
    'failover'     => array(),
    'save_queries' => TRUE,
);
