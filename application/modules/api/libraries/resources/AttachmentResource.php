<?php

require_once __DIR__ . '/BaseResource.php';

/**
 * AttachmentResource
 *
 * Transformer untuk data attachment.
 * Memastikan format response API konsisten.
 */
class AttachmentResource extends BaseResource
{
    /**
     * Transform satu item data attachment.
     *
     * @param  array $item  Row dari tabel attachments
     * @return array
     */
    public static function make(array $item): array
    {
        return [
            'id'                  => (int) $item['id'],

            // Polymorphic info
            'attachmentable_type' => $item['attachmentable_type'] ?? null,
            'attachmentable_id'   => isset($item['attachmentable_id'])
                ? (int) $item['attachmentable_id']
                : null,

            // File info
            'collection_name'     => $item['collection_name'],
            'file_name'           => $item['file_name'],
            'original_name'       => $item['original_name'],
            'mime_type'           => $item['mime_type'],
            'extension'           => $item['extension'],
            'size'                => (int) $item['size'],
            'size_human'          => self::_format_size((int) $item['size']),

            // Media metadata
            'width'               => isset($item['width'])    ? (int) $item['width']    : null,
            'height'              => isset($item['height'])   ? (int) $item['height']   : null,
            'duration'            => isset($item['duration']) ? (int) $item['duration'] : null,

            // Storage
            'disk'                => $item['disk'],
            'url'                 => $item['url'],

            // Timestamps
            'uploaded_by'         => isset($item['uploaded_by']) ? (int) $item['uploaded_by'] : null,
            'created_at'          => $item['created_at'],
            'updated_at'          => $item['updated_at'] ?? null,
        ];
    }

    /**
     * Transform koleksi data attachment.
     *
     * @param  array $data
     * @return array
     */
    public static function collection(array $data): array
    {
        return parent::collectionTransform($data, function ($item) {
            return self::make($item);
        });
    }

    // =========================================================================
    // Private Helpers
    // =========================================================================

    /**
     * Format ukuran file ke format yang mudah dibaca manusia.
     *
     * @param  int $bytes
     * @return string  Misal: "1.5 MB", "200 KB"
     */
    private static function _format_size(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $index = 0;
        $size  = (float) $bytes;

        while ($size >= 1024 && $index < count($units) - 1) {
            $size /= 1024;
            $index++;
        }

        return round($size, 2) . ' ' . $units[$index];
    }
}
