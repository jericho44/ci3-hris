<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migrate extends CI_Controller
{
    private $oracle_db;
    private $mysql_db;

    public function __construct()
    {
        parent::__construct();
        // Load target database (MySQL) - using db_tds config group
        $this->mysql_db = $this->load->database('db_tds', TRUE);
    }

    /**
     * Helper to load Oracle DB lazily so it doesn't fail construction if Oracle is down.
     */
    private function get_oracle_db()
    {
        if (empty($this->oracle_db)) {
            $this->oracle_db = $this->load->database('hris', TRUE);
        }
        return $this->oracle_db;
    }

    /**
     * Dashboard / Review Page
     */
    public function index()
    {
        echo "====================================================================\n";
        echo " MIGRATION SERVICE: ORACLE HRIS ➔ MYSQL (db_tds/hris)\n";
        echo "====================================================================\n\n";

        // 1. Check MySQL Target Tables Status
        echo "[1] Target MySQL Tables Status:\n";
        $mysql_tables = [
            'org_levels', 'organizations', 'cost_centers', 'job_levels', 'jobs', 'job_requirements',
            'countries', 'provinces', 'cities', 'districts', 'subdistricts', 'work_locations', 'tax_offices',
            'religions', 'family_relations', 'business_partners', 'document_categories',
            'employee_statuses', 'marital_statuses', 'payroll_statuses',
            'education_institutions', 'education_levels', 'education_majors', 'education_faculties', 'education_titles',
            'business_entities', 'companies',
            'work_hours', 'special_work_hours', 'calendar_holidays',
            'roles', 'items', 'role_items', 'role_maps',
            'termination_types', 'termination_reasons', 'compensation_types', 'award_types'
        ];
        foreach ($mysql_tables as $table) {
            if ($this->mysql_db->table_exists($table)) {
                $count = $this->mysql_db->count_all($table);
                echo "  ✓ $table: EXISTS (Row count: $count)\n";
            } else {
                echo "  ✗ $table: DOES NOT EXIST (Need to run SQL migration file)\n";
            }
        }
        echo "\n";

        // 2. Check Oracle Tables Status (If reachable)
        echo "[2] Source Oracle Tables Status:\n";
        try {
            $ora = $this->get_oracle_db();
            
            // Map Oracle tables to inspect
            $oracle_tables = [
                'M_LEVELORGANISASI' => 'org_levels',
                'M_ORGANISASI'      => 'organizations',
                'M_COSTCENTER'      => 'cost_centers',
                'M_LEVELJABATAN'    => 'job_levels',
                'M_JABATAN'         => 'jobs',
                'M_PERSYARATAN'     => 'job_requirements',
                // Lokasi
                'M_NEGARA'          => 'countries',
                'M_PROPINSI'        => 'provinces',
                'M_KOTA'            => 'cities',
                'M_KECAMATAN'       => 'districts',
                'M_KELURAHAN'       => 'subdistricts',
                'M_LOKASI'          => 'work_locations',
                'M_KPP'             => 'tax_offices',
                'M_STATUSKARYAWAN'  => 'employee_statuses',
                'M_STATUSPAYROLL'   => 'payroll_statuses',
                'M_LEMBAGA'         => 'education_institutions',
                'M_TINGKATPENDIDIKAN' => 'education_levels',
                'M_JURUSAN'         => 'education_majors',
                'M_FAKULTAS'        => 'education_faculties',
                'M_GELAR'           => 'education_titles',
                'M_BADANUSAHA'      => 'business_entities',
                'M_PERUSAHAAN'      => 'companies',
                'M_JAMKERJA'        => 'work_hours',
                'M_DETAILJAMKERJAHARISPESIAL' => 'special_work_hours',
                'M_HARILIBUR'       => 'calendar_holidays',
            ];

            foreach ($oracle_tables as $ora_table => $my_table) {
                // Check if table exists in Oracle using fast ROWNUM query
                $check = $ora->query("SELECT 1 FROM " . $ora_table . " WHERE ROWNUM <= 1");
                if ($check) {
                    echo "  ✓ $ora_table: OK (Koneksi Sukses)\n";
                } else {
                    echo "  ✗ $ora_table: Table not found or inaccessible\n";
                }
            }
        } catch (Exception $e) {
            echo "  Error connecting to Oracle: " . $e->getMessage() . "\n";
            echo "  (Make sure Oracle server 192.168.100.18 is running and PDO OCI is enabled)\n";
        }
        echo "\n";

        echo "====================================================================\n";
        echo " CARA MENJALANKAN:\n";
        echo "====================================================================\n";
        echo " 1. Buat tabel MySQL Organisasi & Jabatan:\n";
        echo "    database/migrations/create_master_tables.sql\n\n";
        echo " 2. Buat tabel MySQL Lokasi:\n";
        echo "    database/migrations/create_location_tables.sql\n\n";
        echo " 3. Jalankan migrasi per tabel secara manual via CLI:\n";
        echo "    php index.php migrate run <nama_tabel_oracle>\n\n";
        echo "    === Jabatan & Organisasi ===\n";
        echo "    php index.php migrate run M_LEVELJABATAN\n";
        echo "    php index.php migrate run M_JABATAN\n";
        echo "    php index.php migrate run M_LEVELORGANISASI\n";
        echo "    php index.php migrate run M_ORGANISASI\n";
        echo "    php index.php migrate run M_COSTCENTER\n";
        echo "    php index.php migrate run M_PERSYARATAN\n\n";
        echo "    === Lokasi ===\n";
        echo "    php index.php migrate run M_NEGARA\n";
        echo "    php index.php migrate run M_PROPINSI\n";
        echo "    php index.php migrate run M_KOTA\n";
        echo "    php index.php migrate run M_KECAMATAN\n";
        echo "    php index.php migrate run M_KELURAHAN\n";
        echo "    php index.php migrate run M_LOKASI\n";
        echo "    php index.php migrate run M_KPP\n\n";
        echo "    === Business Partner ===\n";
        echo "    php index.php migrate run M_AGAMA\n";
        echo "    php index.php migrate run M_RELASI\n";
        echo "    php index.php migrate run M_BPARTNER\n";
        echo "    php index.php migrate run M_KATDOK\n";
        echo "====================================================================\n";
    }

    /**
     * Run migration for a specific table
     */
    public function run($oracle_table = null)
    {
        if (empty($oracle_table)) {
            echo "Error: Tentukan nama tabel Oracle yang ingin dimigrasi.\n";
            echo "Contoh: php index.php migrate run M_LEVELJABATAN\n";
            return;
        }

        $oracle_table = strtoupper($oracle_table);

        // Test if Oracle IP is reachable using fsockopen to prevent page hanging
        $oracle_ip = '192.168.100.18';
        echo "Langkah 1: Mengetes koneksi port ke $oracle_ip:1521...<br>\n";
        ob_flush(); flush();
        
        $connection = @fsockopen($oracle_ip, 1521, $errno, $errstr, 2);
        if (!$connection) {
            echo "Error: Server Oracle ($oracle_ip:1521) tidak dapat dijangkau.<br>\n";
            echo "Silakan pastikan Anda sudah terhubung ke jaringan VPN kantor atau intranet perusahaan.<br>\n";
            exit;
        }
        fclose($connection);
        echo "Langkah 1 Sukses! Port Oracle terbuka.<br>\n";
        ob_flush(); flush();

        echo "Langkah 2: Menghubungkan ke database Oracle via CodeIgniter...<br>\n";
        ob_flush(); flush();
        $ora = $this->get_oracle_db();
        echo "Langkah 2 Sukses! Database Oracle terhubung.<br>\n";
        ob_flush(); flush();

        // Define column mappings and target tables
        $mappings = [
            'M_LEVELJABATAN' => [
				'target' => 'job_levels',
				'map' => function($row) {
					return [
						'kode_level_jabatan' => $row['KODELEVELJABATAN'] ?? $row['kodeleveljabatan'],
						'nama_level_jabatan' => $row['NAMALEVELJABATAN'] ?? $row['namaleveljabatan'],
						'level_jabatan'      => $row['LEVELJABATAN'] ?? $row['leveljabatan'],
						'created_by'         => 'SYSTEM_MIGRATION',
						'created_at'         => date('Y-m-d H:i:s')
					];
				}
			],
            'M_JABATAN' => [
                'target' => 'jobs',
                'map' => function($row) {
                    return [
                        'kode_jabatan'        => $row['KODEJABATAN'] ?? $row['kodejabatan'],
                        'nama_jabatan'        => $row['NAMAJABATAN'] ?? $row['namajabatan'],
                        'kode_level_jabatan'  => $row['KODELEVELJABATAN'] ?? $row['kodeleveljabatan'],
                        'kode_jabatan_atasan' => $row['KODEJABATANATASAN'] ?? $row['kodejabatanatasan'],
                        'kode_org'            => $row['KODEORG'] ?? $row['kodeorg'],
                        'kode_perusahaan'     => $row['KODEPERUSAHAAN'] ?? $row['kodeperusahaan'],
                        'kode_eselon'         => $row['KODEESELON'] ?? $row['kodeeselon'],
                        'jumlah_posisi'       => $row['JMLPOSISI'] ?? $row['jmlposisi'],
                        'perawal'             => $row['PERAWAL'] ?? $row['perawal'],
						'perakhir'            => $row['PERAKHIR'] ?? $row['perakhir'],
						'kode_grademin'      => $row['KODEGRADEMIN'] ?? $row['kodegrademin'],
						'kode_grademax'      => $row['KODEGRADEMAx'] ?? $row['kodegrademax'],
                        'created_by'          => 'SYSTEM_MIGRATION',
                        'created_at'          => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_LEVELORGANISASI' => [
                'target' => 'org_levels',
                'map' => function($row) {
                    return [
                        'kode_level_org' => $row['KODELEVELORG'] ?? $row['LEVELORG'] ?? $row['levelorg'] ?? $row['kodelevelorg'],
                        'nama_level_org' => $row['NAMA'] ?? $row['nama'] ?? $row['LEVELORGANISASI'] ?? $row['levelorganisasi'],
                        'created_by' => 'SYSTEM_MIGRATION',
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_ORGANISASI' => [
                'target' => 'organizations',
                'map' => function($row) {
                    return [
                        'kode_org'        => $row['KODEORG'] ?? $row['kodeorg'],
                        'nama_org'        => $row['NAMAORG'] ?? $row['namaorg'] ?? $row['NAMA'] ?? $row['nama'],
                        'kode_induk_org'  => $row['KODEINDUKORG'] ?? $row['kodeindukorg'],
                        'kode_level_org'  => $row['KODELEVELORG'] ?? $row['kodelevelorg'] ?? $row['LEVELORG'] ?? $row['levelorg'],
                        'struktur_so_pdf' => $row['STRUKTUR_SO_PDF'] ?? $row['struktur_so_pdf'],
                        'created_by'      => 'SYSTEM_MIGRATION',
                        'created_at'      => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_COSTCENTER' => [
                'target' => 'cost_centers',
                'map' => function($row) {
                    return [
                        'kode_cost_center' => $row['KODECOSTCENTER'] ?? $row['kodecostcenter'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_cost_center' => $row['NAMACOSTCENTER'] ?? $row['namacostcenter'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by' => 'SYSTEM_MIGRATION',
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_PERSYARATAN' => [
                'target' => 'job_requirements',
                'map' => function($row) {
                    return [
                        'kode_persyaratan' => $row['KODEPERSYARATAN'] ?? $row['kodepersyaratan'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_persyaratan' => $row['NAMAPERSYARATAN'] ?? $row['namapersyaratan'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by' => 'SYSTEM_MIGRATION',
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }
            ],
            // ── Lokasi ─────────────────────────────────────────────────────────
            'M_NEGARA' => [
                'target' => 'countries',
                'map' => function($row) {
                    return [
                        'kode_negara' => $row['KODENEGARA'] ?? $row['kodenegara'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_negara' => $row['NAMANEGARA'] ?? $row['namanegara'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by'  => 'SYSTEM_MIGRATION',
                        'created_at'  => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_PROPINSI' => [
                'target' => 'provinces',
                'map' => function($row) {
                    return [
                        'kode_provinsi' => $row['KODEPROPINSI'] ?? $row['KODEPROVINSI'] ?? $row['kodepropinsi'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_provinsi' => $row['NAMAPROPINSI'] ?? $row['NAMAPROVINSI'] ?? $row['namapropinsi'] ?? $row['NAMA'] ?? $row['nama'],
                        'kode_negara'   => $row['KODENEGARA'] ?? $row['kodenegara'],
                        'created_by'    => 'SYSTEM_MIGRATION',
                        'created_at'    => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_KOTA' => [
                'target' => 'cities',
                'map' => function($row) {
                    return [
                        'kode_kota'     => $row['KODEKOTA'] ?? $row['kodekota'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_kota'     => $row['NAMAKOTA'] ?? $row['namakota'] ?? $row['NAMA'] ?? $row['nama'],
                        'kode_provinsi' => $row['KODEPROPINSI'] ?? $row['KODEPROVINSI'] ?? $row['kodepropinsi'],
                        'created_by'    => 'SYSTEM_MIGRATION',
                        'created_at'    => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_KECAMATAN' => [
                'target' => 'districts',
                'map' => function($row) {
                    return [
                        'kode_kecamatan' => $row['KODEKECAMATAN'] ?? $row['kodekecamatan'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_kecamatan' => $row['NAMAKECAMATAN'] ?? $row['namakecamatan'] ?? $row['NAMA'] ?? $row['nama'],
                        'kode_kota'      => $row['KODEKOTA'] ?? $row['kodekota'],
                        'created_by'     => 'SYSTEM_MIGRATION',
                        'created_at'     => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_KELURAHAN' => [
                'target' => 'subdistricts',
                'map' => function($row) {
                    return [
                        'kode_kelurahan' => $row['KODEKELURAHAN'] ?? $row['kodekelurahan'] ?? $row['KODEDESA'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_kelurahan' => $row['NAMAKELURAHAN'] ?? $row['namakelurahan'] ?? $row['NAMADESA'] ?? $row['NAMA'] ?? $row['nama'],
                        'kode_kecamatan' => $row['KODEKECAMATAN'] ?? $row['kodekecamatan'],
                        'created_by'     => 'SYSTEM_MIGRATION',
                        'created_at'     => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_LOKASI' => [
                'target' => 'work_locations',
                'map' => function($row) {
                    return [
                        'kode_lokasi' => $row['KODELOKASI'] ?? $row['kodelokasi'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_lokasi' => $row['NAMALOKASI'] ?? $row['namalokasi'] ?? $row['NAMA'] ?? $row['nama'],
                        'alamat'      => $row['ALAMAT'] ?? $row['alamat'],
                        'kode_kota'   => $row['KODEKOTA'] ?? $row['kodekota'],
                        'created_by'  => 'SYSTEM_MIGRATION',
                        'created_at'  => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_KPP' => [
                'target' => 'tax_offices',
                'map' => function($row) {
                    return [
                        'kode_kpp'  => $row['KODEKPP'] ?? $row['kodekpp'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_kpp'  => $row['NAMAKPP'] ?? $row['namakpp'] ?? $row['NAMA'] ?? $row['nama'],
                        'kode_kota' => $row['KODEKOTA'] ?? $row['kodekota'],
                        'created_by' => 'SYSTEM_MIGRATION',
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }
            ],
            // ── Business Partner ───────────────────────────────────────
            'M_AGAMA' => [
                'target' => 'religions',
                'map' => function($row) {
                    return [
                        'kode_agama' => $row['KODEAGAMA'] ?? $row['kodeagama'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_agama' => $row['NAMAAGAMA'] ?? $row['namaagama'] ?? $row['AGAMA'] ?? $row['agama'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by' => 'SYSTEM_MIGRATION',
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_RELASI' => [
                'target' => 'family_relations',
                'map' => function($row) {
                    return [
                        'kode_hubungan' => $row['KODERELASI'] ?? $row['koderelasi'] ?? $row['KODEHUBUNGAN'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_hubungan' => $row['NAMARELASI'] ?? $row['namarelasi'] ?? $row['NAMAHUBUNGAN'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by'    => 'SYSTEM_MIGRATION',
                        'created_at'    => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_BPARTNER' => [
                'target' => 'business_partners',
                'map' => function($row) {
                    return [
                        'kode_bpartner'  => $row['KODEBPARTNER'] ?? $row['kodebpartner'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_bpartner'  => $row['NAMABPARTNER'] ?? $row['namabpartner'] ?? $row['NAMA'] ?? $row['nama'],
                        'jenis_bpartner' => $row['JENISBPARTNER'] ?? $row['jenisbpartner'] ?? $row['JENIS'] ?? $row['jenis'],
                        'alamat'         => $row['ALAMAT'] ?? $row['alamat'],
                        'telepon'        => $row['TELEPON'] ?? $row['telepon'] ?? $row['TELP'] ?? $row['telp'],
                        'email'          => $row['EMAIL'] ?? $row['email'],
                        'created_by'     => 'SYSTEM_MIGRATION',
                        'created_at'     => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_KATDOK' => [
                'target' => 'document_categories',
                'map' => function($row) {
                    return [
                        'kode_kategori' => $row['KODEKATDOK'] ?? $row['kodekatdok'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_kategori' => $row['NAMAKATDOK'] ?? $row['namakatdok'] ?? $row['NAMA'] ?? $row['nama'],
                        'keterangan'    => $row['KETERANGAN'] ?? $row['keterangan'],
                        'created_by'    => 'SYSTEM_MIGRATION',
                        'created_at'    => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_STATUSKARYAWAN' => [
                'target' => 'employee_statuses',
                'map' => function($row) {
                    return [
                        'kode_status_karyawan' => $row['KODESTATUSKARYAWAN'] ?? $row['kodestatuskaryawan'] ?? $row['KODE'] ?? $row['kode'] ?? $row['STATUS_KARYAWAN'] ?? $row['status_karyawan'],
                        'nama_status_karyawan' => $row['NAMASTATUSKARYAWAN'] ?? $row['namastatuskaryawan'] ?? $row['NAMA'] ?? $row['nama'] ?? $row['STATUS_KARYAWAN'] ?? $row['status_karyawan'],
                        'created_by'           => 'SYSTEM_MIGRATION',
                        'created_at'           => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_STATUSKAWIN' => [
                'target' => 'marital_statuses',
                'map' => function($row) {
                    return [
                        'kode_status_kawin' => $row['KODESTATUSKAWIN'] ?? $row['kodestatuskawin'] ?? $row['KODE'] ?? $row['kode'] ?? $row['STATUS_PERKAWINAN'] ?? $row['status_perkawinan'],
                        'nama_status_kawin' => $row['NAMASTATUSKAWIN'] ?? $row['namastatuskawin'] ?? $row['NAMA'] ?? $row['nama'] ?? $row['STATUS_PERKAWINAN'] ?? $row['status_perkawinan'],
                        'created_by'        => 'SYSTEM_MIGRATION',
                        'created_at'        => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_STATUSPAYROLL' => [
                'target' => 'payroll_statuses',
                'map' => function($row) {
                    return [
                        'kode_status_payroll' => $row['KODESTATUSPAYROLL'] ?? $row['kodestatuspayroll'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_status_payroll' => $row['NAMASTATUSPAYROLL'] ?? $row['namastatuspayroll'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by'          => 'SYSTEM_MIGRATION',
                        'created_at'          => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_LEMBAGA' => [
                'target' => 'education_institutions',
                'map' => function($row) {
                    return [
                        'kode_lembaga' => $row['KODELEMBAGA'] ?? $row['kodelembaga'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_lembaga' => $row['NAMALEMBAGA'] ?? $row['namalembaga'] ?? $row['NAMA'] ?? $row['nama'],
                        'alamat'       => $row['ALAMAT'] ?? $row['alamat'],
                        'created_by'   => 'SYSTEM_MIGRATION',
                        'created_at'   => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_TINGKATPENDIDIKAN' => [
                'target' => 'education_levels',
                'map' => function($row) {
                    return [
                        'kode_tingkat' => $row['KODETINGKAT'] ?? $row['kodetingkat'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_tingkat' => $row['NAMATINGKAT'] ?? $row['namatingkat'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by'   => 'SYSTEM_MIGRATION',
                        'created_at'   => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_JURUSAN' => [
                'target' => 'education_majors',
                'map' => function($row) {
                    return [
                        'kode_jurusan' => $row['KODEJURUSAN'] ?? $row['kodejurusan'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_jurusan' => $row['NAMAJURUSAN'] ?? $row['namajurusan'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by'   => 'SYSTEM_MIGRATION',
                        'created_at'   => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_FAKULTAS' => [
                'target' => 'education_faculties',
                'map' => function($row) {
                    return [
                        'kode_fakultas' => $row['KODEFAKULTAS'] ?? $row['kodefakultas'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_fakultas' => $row['NAMAFAKULTAS'] ?? $row['namafakultas'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by'    => 'SYSTEM_MIGRATION',
                        'created_at'    => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_GELAR' => [
                'target' => 'education_titles',
                'map' => function($row) {
                    return [
                        'kode_gelar' => $row['KODEGELAR'] ?? $row['kodegelar'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_gelar' => $row['NAMAGELAR'] ?? $row['namagelar'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by' => 'SYSTEM_MIGRATION',
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_BADANUSAHA' => [
                'target' => 'business_entities',
                'map' => function($row) {
                    return [
                        'kode_badan_usaha' => $row['KODEBADANUSAHA'] ?? $row['kodebadanusaha'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_badan_usaha' => $row['NAMABADANUSAHA'] ?? $row['namabadanusaha'] ?? $row['NAMA'] ?? $row['nama'],
                        'created_by'       => 'SYSTEM_MIGRATION',
                        'created_at'       => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_PERUSAHAAN' => [
                'target' => 'companies',
                'map' => function($row) {
                    return [
                        'kode_perusahaan'  => $row['KODEPERUSAHAAN'] ?? $row['kodeperusahaan'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_perusahaan'  => $row['NAMAPERUSAHAAN'] ?? $row['namaperusahaan'] ?? $row['NAMA'] ?? $row['nama'],
                        'kode_badan_usaha' => $row['KODEBADANUSAHA'] ?? $row['kodebadanusaha'],
                        'alamat'           => $row['ALAMAT'] ?? $row['alamat'],
                        'telepon'          => $row['TELEPON'] ?? $row['telepon'],
                        'email'            => $row['EMAIL'] ?? $row['email'],
                        'created_by'       => 'SYSTEM_MIGRATION',
                        'created_at'       => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_JAMKERJA' => [
                'target' => 'work_hours',
                'map' => function($row) {
                    return [
                        'kode_jam_kerja' => $row['KODEJAMKERJA'] ?? $row['kodejamkerja'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_jam_kerja' => $row['NAMAJAMKERJA'] ?? $row['namajamkerja'] ?? $row['NAMA'] ?? $row['nama'],
                        'jam_masuk'      => $row['JAMMASUK'] ?? $row['jammasuk'] ?? $row['JAM_MASUK'] ?? '08:00:00',
                        'jam_pulang'     => $row['JAMPULANG'] ?? $row['jampulang'] ?? $row['JAM_PULANG'] ?? '17:00:00',
                        'created_by'     => 'SYSTEM_MIGRATION',
                        'created_at'     => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_DETAILJAMKERJAHARISPESIAL' => [
                'target' => 'special_work_hours',
                'map' => function($row) {
                    return [
                        'kode_jam_kerja_khusus' => $row['KODEDETAILSPESIAL'] ?? $row['kodedetailspesial'] ?? $row['KODE'] ?? $row['kode'],
                        'nama_jam_kerja_khusus' => $row['NAMADETAILSPESIAL'] ?? $row['namadetailspesial'] ?? $row['NAMA'] ?? $row['nama'],
                        'tanggal'               => $row['TANGGAL'] ?? $row['tanggal'],
                        'jam_masuk'             => $row['JAMMASUK'] ?? $row['jammasuk'] ?? '08:00:00',
                        'jam_pulang'            => $row['JAMPULANG'] ?? $row['jampulang'] ?? '17:00:00',
                        'created_by'            => 'SYSTEM_MIGRATION',
                        'created_at'            => date('Y-m-d H:i:s')
                    ];
                }
            ],
            'M_HARILIBUR' => [
                'target' => 'calendar_holidays',
                'map' => function($row) {
                    return [
                        'tanggal'    => $row['TANGGAL'] ?? $row['tanggal'],
                        'keterangan' => $row['KETERANGAN'] ?? $row['keterangan'] ?? 'Hari Libur',
                        'kategori'   => $row['KATEGORI'] ?? $row['kategori'] ?? 'LIBUR_NASIONAL',
                        'created_by' => 'SYSTEM_MIGRATION',
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }
            ],
        ];

        if (!isset($mappings[$oracle_table])) {
            echo "Error: Tabel '$oracle_table' tidak didukung untuk migrasi.<br>\n";
            return;
        }

        $target_table = $mappings[$oracle_table]['target'];
        $map_function = $mappings[$oracle_table]['map'];

        echo "Langkah 3: Memulai migrasi: Oracle $oracle_table ➔ MySQL $target_table...<br>\n";
        ob_flush(); flush();

        // Check if target MySQL table exists
        // if (!$this->mysql_db->table_exists($target_table)) {
        //     echo "Error: Tabel target MySQL '$target_table' belum dibuat.<br>\n";
        //     return;
        // }

		if (!$this->mysql_db->table_exists($target_table)) {
    echo "Membuat tabel {$target_table}...<br>";

    // Ambil sample data untuk mengetahui struktur kolom
    $sample = $map_function($rows[0]);

    $fields = [
        'id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT'
    ];

    foreach ($sample as $column => $value) {
        // Skip id karena sudah dibuat
        if ($column === 'id') {
            continue;
        }

        // Tentukan tipe data sederhana
        if (is_numeric($value)) {
            $type = 'INT';
        } elseif (strtotime($value) !== false && strlen($value) >= 10) {
            $type = 'DATETIME';
        } else {
            $type = 'VARCHAR(255)';
        }

        $fields[] = "`{$column}` {$type} NULL";
    }

    $sql = "
        CREATE TABLE `{$target_table}` (
            " . implode(",\n", $fields) . ",
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB
        DEFAULT CHARSET=utf8mb4
        COLLATE=utf8mb4_unicode_ci;
    ";

    $this->mysql_db->query($sql);

    echo "Tabel {$target_table} berhasil dibuat.<br>";
}

        // Fetch data from Oracle using raw query to bypass Active Record / Metadata lookups
        try {
            echo "Langkah 4: Menjalankan query ke Oracle table '$oracle_table'...<br>\n";
            ob_flush(); flush();
            
            $query = $ora->query("SELECT * FROM " . $oracle_table);
            if (!$query) {
                echo "Error: Gagal membaca data dari Oracle table '$oracle_table'.<br>\n";
                return;
            }

            $rows = $query->result_array();
            $total = count($rows);
            echo "Langkah 4 Sukses! Ditemukan $total baris data di Oracle.<br>\n";
            ob_flush(); flush();

            echo "Langkah 5: Memproses sinkronisasi data ke MySQL...<br>\n";
            ob_flush(); flush();
            
            $success_count = 0;
            $this->mysql_db->trans_start();

			
            foreach ($rows as $row) {
                // Map columns
                $my_data = $map_function($row);
                
                // Check duplicate by unique code field (first key in mapped data is always the code)
                $code_key = array_keys($my_data)[0];
                $code_val = $my_data[$code_key];
				
                $exists = $this->mysql_db->where($code_key, $code_val)->count_all_results($target_table);
                if ($exists > 0) {
                    // Update instead of insert
                    unset($my_data['created_by']);
                    unset($my_data['created_at']);
                    $my_data['updated_by'] = 'SYSTEM_MIGRATION';
                    $my_data['updated_at'] = date('Y-m-d H:i:s');

                    $this->mysql_db->where($code_key, $code_val)->update($target_table, $my_data);
                } else {
                    // Insert new
                    $this->mysql_db->insert($target_table, $my_data);
                }
                $success_count++;
            }

            echo "Langkah 5 Sukses! Menyelesaikan transaksi database MySQL...<br>\n";
            ob_flush(); flush();
            
            $this->mysql_db->trans_complete();

            if ($this->mysql_db->trans_status() === FALSE) {
                echo "Error: Transaksi database MySQL gagal / rollback.<br>\n";
                ob_flush(); flush();
            } else {
                echo "<b>Migrasi berhasil: $success_count data telah diproses.</b><br>\n";
                ob_flush(); flush();
            }

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage() . "\n";
        }
    }
}
