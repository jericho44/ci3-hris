<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class DocumentCategoryResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'              => (int) $item['id'],
            'kode_kategori'   => $item['kode_kategori'],
            'nama_kategori'   => $item['nama_kategori'],
            'keterangan'      => $item['keterangan'],
            'created_at'      => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
