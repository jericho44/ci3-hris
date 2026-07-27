<?php

/**
 * Attachment_controller
 *
 * Controller terpusat untuk semua operasi attachment/file.
 * Sesuai Attachment Standard dari Global Engineering Rules.
 *
 * Endpoints:
 *   GET    /api/v1/attachments           — List attachment (paginated)
 *   GET    /api/v1/attachments/{id}      — Detail attachment by ID
 *   POST   /api/v1/attachments/upload    — Upload file baru
 *   GET    /api/v1/attachments/{id}/view     — View/stream file inline
 *   GET    /api/v1/attachments/{id}/download — Download file
 *   DELETE /api/v1/attachments/{id}/delete   — Soft delete attachment
 */
class Attachment_controller extends API_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('api/M_attachment', 'm_attachment');
        $this->load->library('FileUploader');
        $this->load->library('api/libraries/resources/AttachmentResource');
    }

    // =========================================================================
    // GET /api/v1/attachments
    // =========================================================================

    /**
     * List semua attachment dengan paginasi dan filter.
     *
     * Query params:
     *   ?page=1 ?per_page=10 ?search=keyword ?collection=default
     *   ?sort=created_at ?order=desc
     */
    public function index(): void
    {
        $validation_errors = validate_pagination_params();
        if (! empty($validation_errors)) {
            $this->json_validation($validation_errors);
        }

        $page       = get_page();
        $per_page   = get_per_page();
        $search     = get_search();
        $sort       = get_sort(['created_at', 'original_name', 'size', 'mime_type']);
        $collection = $this->input->get('collection', TRUE) ?: null;

        $total     = $this->m_attachment->count_all($search, $collection);
        $paginator = new Paginator($total, $per_page, $page);

        $data = $this->m_attachment->get_all(
            $per_page,
            $paginator->offset(),
            $search,
            $collection,
            $sort['column'],
            $sort['order']
        );

        $this->json_paginate(
            true,
            'Success',
            AttachmentResource::collection($data),
            $paginator->toArray()
        );
    }

    // =========================================================================
    // GET /api/v1/attachments/{id}
    // =========================================================================

    /**
     * Detail satu attachment berdasarkan ID.
     *
     * @param int $id
     */
    public function show(int $id): void
    {
        $attachment = $this->m_attachment->find_by_id($id);

        if (! $attachment) {
            $this->json_error('Attachment tidak ditemukan', 404);
        }

        $this->json(true, 'Success', AttachmentResource::make($attachment));
    }

    // =========================================================================
    // POST /api/v1/attachments/upload
    // =========================================================================

    /**
     * Upload file baru.
     *
     * Form data:
     *   file                — File yang diupload (required)
     *   collection          — Nama koleksi (optional, default: 'default')
     *   attachmentable_type — Nama model entitas (optional)
     *   attachmentable_id   — ID entitas (optional)
     */
    public function upload(): void
    {
        $collection          = $this->input->post('collection', TRUE)          ?: 'default';
        $attachmentable_type = $this->input->post('attachmentable_type', TRUE) ?: null;
        $attachmentable_id   = $this->input->post('attachmentable_id', TRUE)   ?: null;

        $result = $this->fileuploader->upload('file', [
            'collection' => $collection,
            'disk'       => 'local',
        ]);

        if (! $result['success']) {
            $this->json_error($result['error'], 422);
        }

        $insert_id = $this->m_attachment->create(array_merge($result['data'], [
            'attachmentable_type' => $attachmentable_type,
            'attachmentable_id'   => $attachmentable_id ? (int) $attachmentable_id : null,
            'uploaded_by'         => $this->user['id'] ?? 0,
        ]));

        $attachment = $this->m_attachment->find_by_id($insert_id);

        $this->json(true, 'File berhasil diupload', AttachmentResource::make($attachment), 201);
    }

    // =========================================================================
    // GET /api/v1/attachments/{id}/view
    // =========================================================================

    /**
     * Tampilkan file secara inline di browser.
     * Gambar & PDF ditampilkan inline, lainnya di-download.
     *
     * @param int $id
     */
    public function view(int $id): void
    {
        $attachment = $this->m_attachment->find_by_id($id);

        if (! $attachment) {
            show_404();
        }

        $full_path = $this->fileuploader->get_full_path($attachment['path']);

        if (! file_exists($full_path)) {
            $this->json_error('File tidak ditemukan di storage', 404);
        }

        $mime      = $attachment['mime_type'];
        $is_inline = $this->_is_inline($mime);

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($full_path));
        header('Content-Disposition: ' . ($is_inline ? 'inline' : 'attachment') . '; filename="' . $attachment['original_name'] . '"');
        header('Cache-Control: public, max-age=86400');

        readfile($full_path);
        exit;
    }

    // =========================================================================
    // GET /api/v1/attachments/{id}/download
    // =========================================================================

    /**
     * Download file (selalu sebagai attachment).
     *
     * @param int $id
     */
    public function download(int $id): void
    {
        $attachment = $this->m_attachment->find_by_id($id);

        if (! $attachment) {
            show_404();
        }

        $full_path = $this->fileuploader->get_full_path($attachment['path']);

        if (! file_exists($full_path)) {
            $this->json_error('File tidak ditemukan di storage', 404);
        }

        header('Content-Type: application/octet-stream');
        header('Content-Length: ' . filesize($full_path));
        header('Content-Disposition: attachment; filename="' . $attachment['original_name'] . '"');
        header('Cache-Control: no-cache, no-store, must-revalidate');

        readfile($full_path);
        exit;
    }

    // =========================================================================
    // DELETE /api/v1/attachments/{id}/delete
    // =========================================================================

    /**
     * Soft delete attachment berdasarkan ID.
     *
     * @param int $id
     */
    public function destroy(int $id): void
    {
        $attachment = $this->m_attachment->find_by_id($id);

        if (! $attachment) {
            $this->json_error('Attachment tidak ditemukan', 404);
        }

        $this->m_attachment->delete($attachment['id']);

        $this->json(true, 'Attachment berhasil dihapus');
    }

    // =========================================================================
    // Private
    // =========================================================================

    /**
     * Apakah MIME type bisa ditampilkan inline di browser?
     */
    private function _is_inline(string $mime): bool
    {
        $inline_types = [
            'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml',
            'application/pdf',
            'text/plain',
        ];

        return in_array($mime, $inline_types);
    }
}
