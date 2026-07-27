<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class MaritalStatusResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'                => (int) $item['id'],
            'kode_status_kawin' => $item['kode_status_kawin'],
            'nama_status_kawin' => $item['nama_status_kawin'],
            'created_at'        => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
