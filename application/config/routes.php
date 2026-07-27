<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| URI ROUTING
|--------------------------------------------------------------------------
|
| Routes are defined here. Pattern: example.com/class/method/id/
|
| Docs: https://codeigniter.com/userguide3/general/routing.html
|
*/

/*
|--------------------------------------------------------------------------
| API Routes — /api/v1/...
|--------------------------------------------------------------------------
*/

// ── Auth ──────────────────────────────────────────────────────────────────
$route['api/v1/auth/login'] = 'api/auth_controller/login';
$route['api/v1/auth/me']    = 'api/user_controller/me';

// ── Attachments ───────────────────────────────────────────────────────────
$route['api/v1/attachments']                          = 'api/attachment_controller/index';
$route['api/v1/attachments/upload']                   = 'api/attachment_controller/upload';
$route['api/v1/attachments/(:num)']                   = 'api/attachment_controller/show/$1';
$route['api/v1/attachments/(:num)/view']              = 'api/attachment_controller/view/$1';
$route['api/v1/attachments/(:num)/download']          = 'api/attachment_controller/download/$1';
$route['api/v1/attachments/(:num)/delete']            = 'api/attachment_controller/destroy/$1';

/*
|--------------------------------------------------------------------------
| Web Routes — Login, Dashboard
|--------------------------------------------------------------------------
*/
$route['login']          = 'login/index';
$route['login/do_login'] = 'login/do_login';
$route['logout']         = 'login/logout';
$route['dashboard']      = 'dashboard/index';

/*
|--------------------------------------------------------------------------
| Reserved Routes
|--------------------------------------------------------------------------
*/
$route['default_controller']   = 'welcome';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;
