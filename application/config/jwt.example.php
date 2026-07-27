<?php

/*
|--------------------------------------------------------------------------
| JWT Config — EXAMPLE
|--------------------------------------------------------------------------
|
| Salin file ini menjadi jwt.php dan ganti dengan secret key Anda sendiri.
| JANGAN commit jwt.php ke repository!
|
| cp application/config/jwt.example.php application/config/jwt.php
|
| Tips generate secret key:
|   php -r "echo bin2hex(random_bytes(32));"
|
*/

$config['jwt_key']    = 'GANTI_DENGAN_SECRET_KEY_YANG_KUAT_MINIMAL_32_KARAKTER';
$config['jwt_algo']   = 'HS256';
$config['jwt_expire'] = 60 * 60 * 24; // 24 jam (dalam detik)
