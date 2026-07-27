<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * MY_Controller
 *
 * Base controller untuk semua controller di aplikasi ini.
 * Menyediakan:
 *   - JWT token verification (via verify_token)
 *   - Session-based auth check (via require_login)
 *   - Standardized JSON reject response
 *
 * @property object $user  Data user yang didecode dari JWT token
 */
class MY_Controller extends CI_Controller
{
	/** @var array|null Data user dari JWT token setelah verify_token() */
	public $user = null;

	public function __construct()
	{
		parent::__construct();
	}

    /*
    |--------------------------------------------------------------------------
    | JWT Token Verification
    |--------------------------------------------------------------------------
    | Digunakan oleh API_Controller untuk endpoint yang butuh autentikasi JWT.
    */

	/**
	 * Verifikasi Bearer token dari Authorization header.
	 * Jika valid, set $this->user.
	 * Jika tidak valid, langsung reject dengan HTTP 401.
	 */
	protected function verify_token()
	{
		$headers = $this->input->request_headers();

		// normalisasi ke lowercase agar case-insensitive
		$headers = array_change_key_case($headers, CASE_LOWER);

		if (! isset($headers['authorization'])) {
			$this->_reject('Token required');
		}

		$token   = str_replace('Bearer ', '', $headers['authorization']);
		$decoded = validate_jwt($token);

		if (! $decoded) {
			$this->_reject('Token invalid atau sudah expired');
		}

		$this->user = $decoded;
	}

    /*
    |--------------------------------------------------------------------------
    | Session-based Auth (untuk Web Controller)
    |--------------------------------------------------------------------------
    | Digunakan oleh controller web yang butuh session login.
    */

	/**
	 * Cek apakah user sudah login via session.
	 * Jika belum, redirect ke halaman login.
	 *
	 * @param string $redirect_to URL tujuan jika belum login
	 */
	protected function require_login($redirect_to = 'login')
	{
		if (! $this->session->userdata('is_logged_in')) {
			redirect($redirect_to);
			return;
		}

		// Cek hak akses route secara global
		$controller = strtolower($this->router->class);
		if ($controller === 'dashboard') {
			return; // Dashboard selalu bisa diakses oleh siapa saja yang sudah login
		}

		$allowed = false;
		$akses = $this->session->userdata('akses');
		if (is_array($akses)) {
			foreach ($akses as $a) {
				if (strtolower($a['controller_route']) === $controller) {
					$allowed = true;
					break;
				}
			}
		}

		if (!$allowed) {
			$this->toForbidden();
		}
	}

	/**
	 * Lempar request ke halaman error 403 Forbidden.
	 */
	protected function toForbidden()
	{
		$this->output->set_status_header(403);
		$this->load->view('errors/html/error_forbidden');
		echo $this->output->get_output();
		exit;
	}

	/**
	 * Ambil data user dari session.
	 *
	 * @return array|null
	 */
	protected function get_session_user()
	{
		return $this->session->userdata('user');
	}

    /*
    |--------------------------------------------------------------------------
    | Utility
    |--------------------------------------------------------------------------
    */

	/**
	 * Kirim response JSON 401 dan hentikan eksekusi.
	 *
	 * @param string $message
	 */
	protected function _reject(string $message)
	{
		$this->output
			->set_status_header(401)
			->set_content_type('application/json')
			->set_output(json_encode([
				'success' => false,
				'message' => $message,
				'data'    => null,
			]))
			->_display();

		exit;
	}
}
