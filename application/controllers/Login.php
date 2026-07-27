<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
	}

	/**
	 * Tampilkan halaman login atau redirect jika sudah login.
	 */
	public function index()
	{
		if ($this->session->userdata('is_logged_in')) {
			redirect('dashboard');
			return;
		}

		$this->load->view('login_page');
	}

	/**
	 * Proses form login (POST).
	 */
	public function do_login()
	{
		if ($this->session->userdata('is_logged_in')) {
			redirect('dashboard');
			return;
		}


		$username = trim($this->input->post('username'));
		$password = trim($this->input->post('password'));

		if (empty($username) || empty($password)) {
			$this->session->set_flashdata('error', 'Username dan password wajib diisi.');
			redirect('login');
			return;
		}


		// Load DB & cari user dengan password
		$db = $this->load->database('db_tds', TRUE);
		$sql = "SELECT id, username, name, email, role, ref_nik, password, password_salt 
                FROM users 
                WHERE username = ?
                LIMIT 1";
		$user = $db->query($sql, [$username])->row_array();

		if (!$user) {
			$this->session->set_flashdata('error', 'Username atau password salah.');
			redirect('login');
			return;
		}

		// Verifikasi password menggunakan SecurityManager
		$this->load->library('SecurityManager');
		$valid = SecurityManager::validate($password, $user['password'], $user['password_salt'] ?? NULL);

		if (!$valid) {
			$this->session->set_flashdata('error', 'Username atau password salah.');
			redirect('login');
			return;
		}

		// Tentukan role_id secara dinamis
		$role_id = $user['role'];
		if (empty($role_id)) {
			$kodejabatan = null;
			if (!empty($user['ref_nik'])) {
				try {
					// Muat config database secara dinamis dan set db_debug ke false agar tidak error crash jika Oracle offline
					if (file_exists(APPPATH . 'config/database.php')) {
						include(APPPATH . 'config/database.php');
						if (isset($db['hris'])) {
							$hris_config = $db['hris'];
							$hris_config['db_debug'] = FALSE; // Matikan db_debug
							$ora_db = $this->load->database($hris_config, TRUE);
							if ($ora_db && $ora_db->conn_id !== FALSE) {
								$ora_sql = "SELECT KODEJABATAN FROM H_KARYAWAN WHERE NIK = ? AND ROWNUM = 1";
								$ora_row = $ora_db->query($ora_sql, [$user['ref_nik']])->row_array();
								if ($ora_row) {
									$kodejabatan = $ora_row['KODEJABATAN'] ?? $ora_row['kodejabatan'] ?? null;
								}
							}
						}
					}
				} catch (Throwable $e) {
					// Oracle offline / timeout - ignore
				}
			}

			// Map kodejabatan ke role_id via role_maps
			if ($kodejabatan) {
				$this->load->model('M_role_map', 'm_role_map');
				$role_id = $this->m_role_map->find_role_by_jabatan($kodejabatan);
			}

			// Jika tidak ditemukan, default ke EMPLOYEE (role_id = 2)
			if (empty($role_id)) {
				$role_id = 2; // EMPLOYEE
			}
		}

		// Ambil matrix permissions dari database jika tabel ada
		$akses = [];
		$table_exists = $db->table_exists('role_items');
		if ($table_exists) {
			// Self-healing database check: daftarkan modul fresh ke tabel items jika belum ada
			// $fresh_modules = [
			//     ['name' => 'Dashboard', 'controller' => 'dashboard', 'method' => 'index', 'alias' => 'Dashboard', 'type' => 1, 'is_menu' => '1', 'icon' => 'fas fa-home'],
			//     ['name' => 'Organisasi', 'controller' => 'organisasi', 'method' => 'index', 'alias' => 'Organisasi', 'type' => 1, 'is_menu' => '1', 'icon' => 'bi bi-diagram-3'],
			//     ['name' => 'Jabatan', 'controller' => 'jabatan', 'method' => 'index', 'alias' => 'Jabatan', 'type' => 1, 'is_menu' => '1', 'icon' => 'bi bi-person-badge'],
			//     ['name' => 'Lokasi', 'controller' => 'lokasi', 'method' => 'index', 'alias' => 'Lokasi', 'type' => 1, 'is_menu' => '1', 'icon' => 'bi bi-geo-alt'],
			//     ['name' => 'Business Partner', 'controller' => 'business_partner', 'method' => 'index', 'alias' => 'Business Partner', 'type' => 1, 'is_menu' => '1', 'icon' => 'bi bi-people'],
			//     ['name' => 'Status', 'controller' => 'status', 'method' => 'index', 'alias' => 'Status', 'type' => 1, 'is_menu' => '1', 'icon' => 'bi bi-check-circle'],
			//     ['name' => 'Pendidikan', 'controller' => 'pendidikan', 'method' => 'index', 'alias' => 'Pendidikan', 'type' => 1, 'is_menu' => '1', 'icon' => 'bi bi-book'],
			//     ['name' => 'Perusahaan', 'controller' => 'perusahaan', 'method' => 'index', 'alias' => 'Perusahaan', 'type' => 1, 'is_menu' => '1', 'icon' => 'bi bi-building'],
			//     ['name' => 'Jam Kerja & Libur', 'controller' => 'jam_kerja', 'method' => 'index', 'alias' => 'Jam Kerja & Libur', 'type' => 1, 'is_menu' => '1', 'icon' => 'bi bi-clock'],
			// ];

			// foreach ($fresh_modules as $mod) {
			//     // Cek apakah item dengan controller ini sudah ada
			//     $check_sql = "SELECT id FROM items WHERE controller = ? LIMIT 1";
			//     $item_row = $db->query($check_sql, [$mod['controller']])->row_array();

			//     if (!$item_row) {
			//         // Cek jika name bentrok
			//         $name_check = $db->query("SELECT id FROM items WHERE name = ? LIMIT 1", [$mod['name']])->row_array();
			//         $unique_name = $mod['name'];
			//         if ($name_check) {
			//             $unique_name = $mod['name'] . ' Fresh';
			//         }

			//         $insert_sql = "INSERT INTO items (name, controller, method, alias, type, is_menu, icon, status) 
			//                        VALUES (?, ?, ?, ?, ?, ?, ?, 'A')";
			//         $db->query($insert_sql, [
			//             $unique_name,
			//             $mod['controller'],
			//             $mod['method'],
			//             $mod['alias'],
			//             $mod['type'],
			//             $mod['is_menu'],
			//             $mod['icon']
			//         ]);
			//         $item_id = $db->insert_id();
			//     } else {
			//         $item_id = $item_row['id'];
			//     }

			//     // Berikan akses penuh ke Administrator (role_id = 1) dan HRD (role_id = 3)
			//     foreach ([1, 3] as $r_id) {
			//         $role_check = $db->query("SELECT role_id FROM role_items WHERE role_id = ? AND item_id = ? LIMIT 1", [$r_id, $item_id])->row_array();
			//         if (!$role_check) {
			//             $db->query("INSERT INTO role_items (role_id, item_id, is_select, is_create, is_update, is_delete) 
			//                         VALUES (?, ?, 1, 1, 1, 1)", [$r_id, $item_id]);
			//         }
			//     }
			// }

			$this->load->model('M_role_item', 'm_role_item');
			$permissions = $this->m_role_item->get_permissions_by_role($role_id);

			foreach ($permissions as $p) {
				if ($p['is_select'] == 1) { // Hanya masukkan jika user memiliki izin melihat/mengakses
					// Konversi tipe menu numeric ke string untuk layout view
					$type_str = 'MASTER';
					if ($p['type'] == 2) {
						$type_str = 'REPORT';
					} elseif ($p['type'] == 3) {
						$type_str = 'ROOT';
					}

					$akses[] = [
						'modules_type'     => $type_str,
						'controller_route' => $p['controller'],
						'modules_name'     => $p['alias'],
						'icon'             => $p['icon'],
						'is_select'        => (int) $p['is_select'],
						'is_create'        => (int) $p['is_create'],
						'is_update'        => (int) $p['is_update'],
						'is_delete'        => (int) $p['is_delete'],
					];
				}
			}
		}

		// // Fallback default jika tabel belum dibuat atau data kosong
		// if (empty($akses)) {
		//     $akses = [
		//         [
		//             'modules_type'     => 'MASTER',
		//             'controller_route' => 'organisasi',
		//             'modules_name'     => 'Organisasi',
		//             'icon'             => 'bi bi-diagram-3',
		//             'is_select' => 1, 'is_create' => 1, 'is_update' => 1, 'is_delete' => 1
		//         ],
		//         [
		//             'modules_type'     => 'MASTER',
		//             'controller_route' => 'jabatan',
		//             'modules_name'     => 'Jabatan',
		//             'icon'             => 'bi bi-person-badge',
		//             'is_select' => 1, 'is_create' => 1, 'is_update' => 1, 'is_delete' => 1
		//         ],
		//         [
		//             'modules_type'     => 'MASTER',
		//             'controller_route' => 'lokasi',
		//             'modules_name'     => 'Lokasi',
		//             'icon'             => 'bi bi-geo-alt',
		//             'is_select' => 1, 'is_create' => 1, 'is_update' => 1, 'is_delete' => 1
		//         ],
		//         [
		//             'modules_type'     => 'MASTER',
		//             'controller_route' => 'business_partner',
		//             'modules_name'     => 'Business Partner',
		//             'icon'             => 'bi bi-people',
		//             'is_select' => 1, 'is_create' => 1, 'is_update' => 1, 'is_delete' => 1
		//         ],
		//         [
		//             'modules_type'     => 'MASTER',
		//             'controller_route' => 'status',
		//             'modules_name'     => 'Status',
		//             'icon'             => 'bi bi-check-circle',
		//             'is_select' => 1, 'is_create' => 1, 'is_update' => 1, 'is_delete' => 1
		//         ],
		//         [
		//             'modules_type'     => 'MASTER',
		//             'controller_route' => 'pendidikan',
		//             'modules_name'     => 'Pendidikan',
		//             'icon'             => 'bi bi-book',
		//             'is_select' => 1, 'is_create' => 1, 'is_update' => 1, 'is_delete' => 1
		//         ],
		//         [
		//             'modules_type'     => 'MASTER',
		//             'controller_route' => 'perusahaan',
		//             'modules_name'     => 'Perusahaan',
		//             'icon'             => 'bi bi-building',
		//             'is_select' => 1, 'is_create' => 1, 'is_update' => 1, 'is_delete' => 1
		//         ],
		//         [
		//             'modules_type'     => 'MASTER',
		//             'controller_route' => 'jam_kerja',
		//             'modules_name'     => 'Jam Kerja & Libur',
		//             'icon'             => 'bi bi-clock',
		//             'is_select' => 1, 'is_create' => 1, 'is_update' => 1, 'is_delete' => 1
		//         ]
		//     ];
		// }

		// Set session
		$this->session->set_userdata([
			'is_logged_in' => true,
			'user_id'      => $user['id'],
			'username'     => $user['username'],
			'name'         => $user['name'],
			'email'        => $user['email'],
			'role'         => $role_id,
			'data'         => [
				'nama_user' => $user['name'],
				'id_user'   => $user['username']
			],
			'akses'        => $akses
		]);


		redirect('dashboard');
	}

	/**
	 * Logout — hapus session dan redirect ke login.
	 */
	public function logout()
	{
		$this->session->sess_destroy();
		redirect('login');
	}
}
