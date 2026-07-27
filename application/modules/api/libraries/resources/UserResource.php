<?php

require_once __DIR__ . '/BaseResource.php';

/**
 * UserResource
 *
 * Transformer untuk data user.
 * Memastikan field yang dikembalikan ke API konsisten
 * dan tidak mengekspos data sensitif (password, dll).
 */
class UserResource extends BaseResource
{
    /**
     * Transform satu item data user.
     *
     * @param  array $item  Row data dari database
     * @return array        Data yang sudah ditransform
     */
    public static function make(array $item): array
    {
        return [
            'id'         => (int) ($item['id'] ?? 0),
            'username'   => $item['username'] ?? null,
            'name'       => $item['name'] ?? null,
            'email'      => $item['email'] ?? null,
            'role'       => $item['role'] ?? null,
            'created_at' => $item['created_at'] ?? null,
        ];
    }

    /**
     * Transform koleksi data user.
     *
     * @param  array $data  Array of rows dari database
     * @return array
     */
    public static function collection(array $data): array
    {
        return parent::collectionTransform($data, function ($item) {
            return self::make($item);
        });
    }
}
