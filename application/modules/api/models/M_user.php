<?php

/**
 * M_user
 *
 * Model generik untuk operasi user.
 * Terhubung ke database db_tds (erpteknik).
 *
 * Sesuaikan nama tabel dan kolom dengan skema database Anda.
 */
class M_user extends CI_Model
{
    /** @var object Database connection */
    private $db_conn;

    /** @var string Nama tabel user */
    protected $table = 'users';

    public function __construct()
    {
        parent::__construct();
        $this->db_conn = $this->load->database('db_tds', TRUE);
    }

    /**
     * Cari user berdasarkan username.
     *
     * @param  string $username
     * @return array|null
     */
    public function find_by_username(string $username): ?array
    {
        $result = $this->db_conn
            ->select('id, username, name, email, role, created_at')
            ->where('username', $username)
            ->where('deleted_at IS NULL')
            ->get($this->table)
            ->row_array();

        return $result ?: null;
    }

    /**
     * Cari user berdasarkan ID.
     *
     * @param  int $id
     * @return array|null
     */
    public function find_by_id(int $id): ?array
    {
        $result = $this->db_conn
            ->select('id, username, name, email, role, created_at')
            ->where('id', $id)
            ->where('deleted_at IS NULL')
            ->get($this->table)
            ->row_array();

        return $result ?: null;
    }

    /**
     * Ambil semua user (dengan paginasi opsional).
     *
     * @param  int $limit
     * @param  int $offset
     * @return array
     */
    public function get_all(int $limit = 10, int $offset = 0): array
    {
        return $this->db_conn
            ->select('id, username, name, email, role, created_at')
            ->where('deleted_at IS NULL')
            ->order_by('created_at', 'DESC')
            ->limit($limit, $offset)
            ->get($this->table)
            ->result_array();
    }

    /**
     * Hitung total user (untuk paginasi).
     *
     * @return int
     */
    public function count_all(): int
    {
        return $this->db_conn
            ->where('deleted_at IS NULL')
            ->count_all_results($this->table);
    }

    /**
     * Insert user baru.
     *
     * @param  array $data
     * @return int   Insert ID
     */
    public function create(array $data): int
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db_conn->insert($this->table, $data);
        return $this->db_conn->insert_id();
    }

    /**
     * Update user berdasarkan ID.
     *
     * @param  int   $id
     * @param  array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db_conn
            ->where('id', $id)
            ->update($this->table, $data);
    }

    /**
     * Soft delete user berdasarkan ID.
     *
     * @param  int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->db_conn
            ->where('id', $id)
            ->update($this->table, [
                'deleted_at' => date('Y-m-d H:i:s'),
            ]);
    }
}
