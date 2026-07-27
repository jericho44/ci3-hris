<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * API_Controller
 *
 * Base controller khusus untuk semua API endpoint.
 * Setiap request ke controller ini WAJIB menyertakan Bearer token JWT
 * di header Authorization.
 *
 * Standard Response Envelope:
 * {
 *   "success": true|false,
 *   "message": "...",
 *   "data": {}|[]|null,
 *   "meta": {
 *     "request_id": "uuid-v4",
 *     "timestamp": "2026-07-23T14:00:00+07:00"
 *   }
 * }
 *
 * List Response Envelope (dengan pagination):
 * {
 *   "success": true,
 *   "message": "Success",
 *   "data": [],
 *   "meta": {
 *     "pagination": {
 *       "current_page": 1, "last_page": 10,
 *       "per_page": 10, "total": 100,
 *       "from": 1, "to": 10,
 *       "has_next": true, "has_previous": false
 *     },
 *     "request_id": "uuid-v4",
 *     "timestamp": "2026-07-23T14:00:00+07:00"
 *   }
 * }
 *
 * Validation Error (HTTP 422):
 * {
 *   "success": false,
 *   "message": "Validation Error",
 *   "errors": { "field": "message" },
 *   "meta": { "request_id": "...", "timestamp": "..." }
 * }
 */
class API_Controller extends MY_Controller
{
    /** @var string Request ID unik untuk setiap request */
    protected $request_id;

    public function __construct()
    {
        parent::__construct();

        // Generate unique request ID
        $this->request_id = $this->_generate_request_id();

        // Set Request-ID di response header
        $this->output->set_header('X-Request-ID: ' . $this->request_id);

        $this->verify_token();
    }

    // =========================================================================
    // Response Helpers
    // =========================================================================

    /**
     * Kirim response JSON standar (single resource / simple response).
     *
     * @param bool   $success
     * @param string $message
     * @param mixed  $data     Object, array, atau null
     * @param int    $code     HTTP status code (default: 200)
     */
    protected function json(bool $success, string $message, $data = null, int $code = 200): void
    {
        $this->_send([
            'success' => $success,
            'message' => $message,
            'data'    => $data,
            'meta'    => $this->_build_meta(),
        ], $code);
    }

    /**
     * Kirim response JSON untuk list dengan pagination.
     *
     * @param bool   $success
     * @param string $message
     * @param array  $data         Array of items
     * @param array  $pagination   Output dari Paginator::toArray()
     * @param int    $code
     */
    protected function json_paginate(bool $success, string $message, array $data, array $pagination, int $code = 200): void
    {
        $this->_send([
            'success' => $success,
            'message' => $message,
            'data'    => $data,
            'meta'    => array_merge($this->_build_meta(), [
                'pagination' => $pagination,
            ]),
        ], $code);
    }

    /**
     * Kirim response JSON error (4xx / 5xx).
     *
     * @param string $message
     * @param int    $code
     */
    protected function json_error(string $message, int $code = 400): void
    {
        $this->json(false, $message, null, $code);
    }

    /**
     * Kirim response JSON 422 Validation Error.
     *
     * @param array $errors  Field-level errors: ['field' => 'message']
     */
    protected function json_validation(array $errors): void
    {
        $this->_send([
            'success' => false,
            'message' => 'Validation Error',
            'errors'  => $errors,
            'meta'    => $this->_build_meta(),
        ], 422);
    }

    /**
     * Kirim response JSON 401 Unauthorized (override dari MY_Controller).
     *
     * @param string $message
     */
    protected function _reject(string $message): void
    {
        $this->_send([
            'success' => false,
            'message' => $message,
            'data'    => null,
            'meta'    => $this->_build_meta(),
        ], 401);
    }

    // =========================================================================
    // Internal Helpers
    // =========================================================================

    /**
     * Kirim output JSON dan hentikan eksekusi.
     *
     * @param array $body
     * @param int   $code
     */
    private function _send(array $body, int $code): void
    {
        $this->output
            ->set_status_header($code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(
                $body,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
            ))
            ->_display();

        exit;
    }

    /**
     * Build meta object standar yang disertakan di setiap response.
     *
     * @return array
     */
    private function _build_meta(): array
    {
        return [
            'request_id' => $this->request_id,
            'timestamp'  => date('c'), // ISO 8601
        ];
    }

    /**
     * Generate UUID v4 sebagai request ID.
     *
     * @return string
     */
    private function _generate_request_id(): string
    {
        $data = function_exists('random_bytes')
            ? random_bytes(16)
            : openssl_random_pseudo_bytes(16);

        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
