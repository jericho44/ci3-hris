<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * FileUploader
 *
 * Library CI3 untuk menangani upload file secara terpusat.
 * Sesuai Attachment Standard dari Global Engineering Rules.
 *
 * Cara pakai:
 *
 *   $this->load->library('FileUploader');
 *
 *   $result = $this->fileuploader->upload('file', [
 *       'collection' => 'avatar',
 *       'disk'       => 'local',
 *   ]);
 *
 *   if ($result['success']) {
 *       $attachment_data = $result['data'];
 *   } else {
 *       // $result['error']
 *   }
 */
class FileUploader
{
    /** @var object CI instance */
    private $CI;

    /** @var string Base path untuk upload */
    private $base_path;

    /** @var string Base URL untuk file */
    private $base_url;

    /** Tipe MIME yang diizinkan per kategori */
    const ALLOWED_TYPES = [
        'image'    => ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'],
        'video'    => ['video/mp4', 'video/avi', 'video/mkv', 'video/mov', 'video/webm'],
        'audio'    => ['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg', 'audio/aac'],
        'document' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain', 'text/csv',
        ],
        'archive'  => [
            'application/zip',
            'application/x-rar-compressed',
            'application/x-tar',
            'application/gzip',
        ],
    ];

    /** Ukuran maksimum file (bytes): default 10MB */
    const MAX_FILE_SIZE = 10 * 1024 * 1024;

    public function __construct()
    {
        $this->CI        = &get_instance();
        $this->base_path = rtrim(FCPATH, '/') . '/attachments/';
        $this->base_url  = rtrim($this->CI->config->item('base_url'), '/') . '/attachments/';
    }

    // =========================================================================
    // Public Methods
    // =========================================================================

    /**
     * Upload file dari form input.
     *
     * @param  string $field_name  Nama input file di form
     * @param  array  $options     ['collection' => 'default', 'disk' => 'local', 'max_size' => int]
     * @return array               ['success' => bool, 'data' => array, 'error' => string]
     */
    public function upload(string $field_name = 'file', array $options = []): array
    {
        // Cek apakah ada file yang diupload
        if (empty($_FILES[$field_name]['name'])) {
            return ['success' => false, 'error' => 'Tidak ada file yang diupload'];
        }

        $file       = $_FILES[$field_name];
        $collection = $options['collection'] ?? 'default';
        $disk       = $options['disk']       ?? 'local';
        $max_size   = $options['max_size']   ?? self::MAX_FILE_SIZE;

        // Validasi ukuran
        if ($file['size'] > $max_size) {
            $max_mb = round($max_size / (1024 * 1024), 1);
            return ['success' => false, 'error' => "Ukuran file melebihi batas maksimum {$max_mb}MB"];
        }

        // Deteksi mime type menggunakan finfo (lebih akurat dari extension)
        $mime_type = $this->_detect_mime($file['tmp_name']);
        if (! $mime_type) {
            return ['success' => false, 'error' => 'Tipe file tidak dapat dideteksi'];
        }

        // Cek tipe yang diizinkan
        $category = $this->_get_category($mime_type);
        if (! $category) {
            return ['success' => false, 'error' => "Tipe file '{$mime_type}' tidak diizinkan"];
        }

        // Generate nama file unik
        $extension     = $this->_get_extension($file['name'], $mime_type);
        $unique_name   = $this->_generate_filename($extension);
        $original_name = $file['name'];

        // Buat folder tujuan
        $dest_dir = $this->base_path . $collection . '/';
        if (! is_dir($dest_dir)) {
            mkdir($dest_dir, 0755, true);
        }

        $dest_path = $dest_dir . $unique_name;

        // Pindahkan file
        if (! move_uploaded_file($file['tmp_name'], $dest_path)) {
            return ['success' => false, 'error' => 'Gagal memindahkan file ke storage'];
        }

        // Hitung checksum
        $checksum = md5_file($dest_path);

        // Ambil metadata gambar jika image
        $width = $height = null;
        if ($category === 'image' && function_exists('getimagesize')) {
            $img_info = @getimagesize($dest_path);
            if ($img_info) {
                $width  = $img_info[0];
                $height = $img_info[1];
            }
        }

        $relative_path = $collection . '/' . $unique_name;
        $public_url    = $this->base_url . $relative_path;

        return [
            'success' => true,
            'data'    => [
                'collection_name' => $collection,
                'file_name'       => $unique_name,
                'original_name'   => $original_name,
                'mime_type'       => $mime_type,
                'extension'       => $extension,
                'size'            => $file['size'],
                'checksum'        => $checksum,
                'width'           => $width,
                'height'          => $height,
                'duration'        => null,
                'disk'            => $disk,
                'path'            => $relative_path,
                'url'             => $public_url,
            ],
        ];
    }

    /**
     * Hapus file dari storage.
     *
     * @param  string $path  Relative path (misal: 'default/abc123.jpg')
     * @return bool
     */
    public function delete(string $path): bool
    {
        $full_path = $this->base_path . $path;

        if (file_exists($full_path)) {
            return unlink($full_path);
        }

        return false;
    }

    /**
     * Dapatkan full path dari relative path.
     *
     * @param  string $path
     * @return string
     */
    public function get_full_path(string $path): string
    {
        return $this->base_path . $path;
    }

    /**
     * Dapatkan semua kategori mime type yang diizinkan sebagai flat array.
     *
     * @return array
     */
    public function get_all_allowed_types(): array
    {
        return array_merge(...array_values(self::ALLOWED_TYPES));
    }

    // =========================================================================
    // Private Helpers
    // =========================================================================

    /**
     * Deteksi MIME type menggunakan finfo.
     */
    private function _detect_mime(string $tmp_path): ?string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $tmp_path);
            finfo_close($finfo);
            return $mime ?: null;
        }

        if (function_exists('mime_content_type')) {
            return mime_content_type($tmp_path) ?: null;
        }

        return null;
    }

    /**
     * Dapatkan kategori file dari MIME type.
     */
    private function _get_category(string $mime_type): ?string
    {
        foreach (self::ALLOWED_TYPES as $category => $types) {
            if (in_array($mime_type, $types)) {
                return $category;
            }
        }

        return null;
    }

    /**
     * Dapatkan extension file.
     */
    private function _get_extension(string $original_name, string $mime_type): string
    {
        $ext_map = [
            'image/jpeg'       => 'jpg',
            'image/png'        => 'png',
            'image/gif'        => 'gif',
            'image/webp'       => 'webp',
            'image/svg+xml'    => 'svg',
            'video/mp4'        => 'mp4',
            'video/avi'        => 'avi',
            'video/mkv'        => 'mkv',
            'audio/mpeg'       => 'mp3',
            'audio/wav'        => 'wav',
            'application/pdf'  => 'pdf',
            'application/zip'  => 'zip',
            'text/plain'       => 'txt',
            'text/csv'         => 'csv',
        ];

        if (isset($ext_map[$mime_type])) {
            return $ext_map[$mime_type];
        }

        // Fallback ke extension dari nama file asli
        $parts = explode('.', $original_name);
        return strtolower(end($parts)) ?: 'bin';
    }

    /**
     * Generate nama file unik berdasarkan waktu + random.
     */
    private function _generate_filename(string $extension): string
    {
        $random = function_exists('random_bytes')
            ? bin2hex(random_bytes(8))
            : uniqid('', true);

        return date('YmdHis') . '_' . $random . '.' . $extension;
    }
}
