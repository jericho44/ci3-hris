<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class CountryResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'           => (int) $item['id'],
            'kode_negara'  => $item['kode_negara'],
            'nama_negara'  => $item['nama_negara'],
            'created_at'   => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, function ($item) {
            return self::make($item);
        });
    }
}
