<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * jwt_helper
 *
 * Helper untuk generate dan validasi JSON Web Token (JWT)
 * menggunakan library Firebase JWT (HS256).
 *
 * Config diambil dari application/config/jwt.php:
 *   - jwt_key    : Secret key
 *   - jwt_algo   : Algorithm (default: HS256)
 *   - jwt_expire : Durasi token dalam detik (default: 86400 = 24 jam)
 */

require_once APPPATH . 'libraries/jwt/JWT.php';
require_once APPPATH . 'libraries/jwt/Key.php';
require_once APPPATH . 'libraries/jwt/ExpiredException.php';
require_once APPPATH . 'libraries/jwt/SignatureInvalidException.php';
require_once APPPATH . 'libraries/jwt/BeforeValidException.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

if (! function_exists('generate_jwt')) {
    /**
     * Generate JWT token dari payload.
     *
     * @param  array  $payload  Data yang akan di-encode (misal: ['id' => 1, 'username' => 'admin'])
     * @return string           JWT token string
     */
    function generate_jwt(array $payload): string
    {
        $CI = &get_instance();
        $CI->config->load('jwt');

        $key    = $CI->config->item('jwt_key');
        $algo   = $CI->config->item('jwt_algo');
        $expire = $CI->config->item('jwt_expire');

        $issuedAt = time();

        $data = array_merge($payload, [
            'iat' => $issuedAt,
            'exp' => $issuedAt + $expire,
        ]);

        return JWT::encode($data, $key, $algo);
    }
}

if (! function_exists('validate_jwt')) {
    /**
     * Validasi dan decode JWT token.
     *
     * @param  string      $token  JWT token string
     * @return array|false         Decoded payload sebagai array, atau false jika tidak valid
     */
    function validate_jwt(string $token)
    {
        $CI = &get_instance();
        $CI->config->load('jwt');

        $key  = $CI->config->item('jwt_key');
        $algo = $CI->config->item('jwt_algo');

        try {
            $decoded = JWT::decode($token, new Key($key, $algo));
            return (array) $decoded;
        } catch (Exception $e) {
            log_message('error', 'JWT validation failed: ' . $e->getMessage());
            return false;
        }
    }
}
