<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class BusinessEntityResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'                => (int) $item['id'],
            'kode_badan_usaha'  => $item['kode_badan_usaha'],
            'nama_badan_usaha'  => $item['nama_badan_usaha'],
            'created_at'        => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
