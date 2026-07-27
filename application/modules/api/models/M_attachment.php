<?php

/**
 * M_attachment
 *
 * Model untuk tabel `attachments`.
 * Support polymorphic relationship dan soft delete.
 * Sesuai Attachment Standard dari Global Engineering Rules.
 *
 * Polymorphic:
 *   attachmentable_type = nama model/entitas (misal: 'users', 'products')
 *   attachmentable_id   = ID dari entitas tersebut
 */
class M_attachment extends CI_Model
{
    /** @var object Database connection */
    private $db_conn;

    /** @var string Nama tabel */
    protected $table = 'attachments';

    public function __construct()
    {
        parent::__construct();
        $this->db_conn = $this->load->database('db_tds', TRUE);
    }

    // =========================================================================
    // READ
    // =========================================================================

    /**
     * Ambil semua attachment dengan paginasi.
     *
     * @param  int         $limit
     * @param  int         $offset
     * @param  string|null $search       Cari di file_name atau original_name
     * @param  string|null $collection   Filter by collection_name
     * @param  string      $sort_column
     * @param  string      $sort_order
     * @return array
     */
    public function get_all(
        int     $limit       = 10,
        int     $offset      = 0,
        ?string $search      = null,
        ?string $collection  = null,
        string  $sort_column = 'created_at',
        string  $sort_order  = 'DESC'
    ): array {
        $this->db_conn
            ->select('id, attachmentable_type, attachmentable_id, collection_name,
                      file_name, original_name, mime_type, extension, size,
                      width, height, duration, disk, path, url,
                      uploaded_by, created_at, updated_at')
            ->where('deleted_at IS NULL')
            ->order_by($sort_column, $sort_order)
            ->limit($limit, $offset);

        if ($search) {
            $this->db_conn->group_start()
                ->like('original_name', $search)
                ->or_like('file_name', $search)
                ->group_end();
        }

        if ($collection) {
            $this->db_conn->where('collection_name', $collection);
        }

        return $this->db_conn->get($this->table)->result_array();
    }

    /**
     * Hitung total attachment untuk paginasi.
     *
     * @param  string|null $search
     * @param  string|null $collection
     * @return int
     */
    public function count_all(?string $search = null, ?string $collection = null): int
    {
        $this->db_conn->where('deleted_at IS NULL');

        if ($search) {
            $this->db_conn->group_start()
                ->like('original_name', $search)
                ->or_like('file_name', $search)
                ->group_end();
        }

        if ($collection) {
            $this->db_conn->where('collection_name', $collection);
        }

        return $this->db_conn->count_all_results($this->table);
    }

    /**
     * Cari attachment berdasarkan ID.
     *
     * @param  int $id
     * @return array|null
     */
    public function find_by_id(int $id): ?array
    {
        $result = $this->db_conn
            ->where('id', $id)
            ->where('deleted_at IS NULL')
            ->get($this->table)
            ->row_array();

        return $result ?: null;
    }

    /**
     * Ambil semua attachment milik suatu entitas (polymorphic).
     *
     * @param  string      $type        Nama entitas (misal: 'users')
     * @param  int         $id          ID entitas
     * @param  string|null $collection  Filter by collection
     * @return array
     */
    public function get_by_model(string $type, int $id, ?string $collection = null): array
    {
        $this->db_conn
            ->where('attachmentable_type', $type)
            ->where('attachmentable_id', $id)
            ->where('deleted_at IS NULL')
            ->order_by('created_at', 'DESC');

        if ($collection) {
            $this->db_conn->where('collection_name', $collection);
        }

        return $this->db_conn->get($this->table)->result_array();
    }

    // =========================================================================
    // WRITE
    // =========================================================================

    /**
     * Simpan data attachment baru ke database.
     *
     * @param  array $data  Data dari FileUploader + info tambahan
     * @return int          Insert ID
     */
    public function create(array $data): int
    {
        $row = [
            'attachmentable_type' => $data['attachmentable_type'] ?? null,
            'attachmentable_id'   => $data['attachmentable_id']   ?? null,
            'collection_name'     => $data['collection_name']     ?? 'default',
            'file_name'           => $data['file_name'],
            'original_name'       => $data['original_name'],
            'mime_type'           => $data['mime_type'],
            'extension'           => $data['extension'],
            'size'                => $data['size'],
            'checksum'            => $data['checksum']            ?? null,
            'width'               => $data['width']               ?? null,
            'height'              => $data['height']              ?? null,
            'duration'            => $data['duration']            ?? null,
            'disk'                => $data['disk']                ?? 'local',
            'path'                => $data['path'],
            'url'                 => $data['url']                 ?? null,
            'uploaded_by'         => $data['uploaded_by'],
            'created_at'          => date('Y-m-d H:i:s'),
        ];

        $this->db_conn->insert($this->table, $row);
        return $this->db_conn->insert_id();
    }

    /**
     * Soft delete attachment berdasarkan ID.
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

    /**
     * Restore attachment yang sudah di-soft-delete.
     *
     * @param  int $id
     * @return bool
     */
    public function restore(int $id): bool
    {
        return $this->db_conn
            ->where('id', $id)
            ->update($this->table, [
                'deleted_at' => null,
            ]);
    }
}
