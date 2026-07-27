<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class TaxOfficeResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'         => (int) $item['id'],
            'kode_kpp'   => $item['kode_kpp'],
            'nama_kpp'   => $item['nama_kpp'],
            'kode_kota'  => $item['kode_kota'],
            'created_at' => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, function ($item) {
            return self::make($item);
        });
    }
}
