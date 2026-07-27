<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class ReligionResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'          => (int) $item['id'],
            'kode_agama'  => $item['kode_agama'],
            'nama_agama'  => $item['nama_agama'],
            'created_at'  => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
