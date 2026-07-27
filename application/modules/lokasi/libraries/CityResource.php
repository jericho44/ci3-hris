<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class CityResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'             => (int) $item['id'],
            'kode_kota'      => $item['kode_kota'],
            'nama_kota'      => $item['nama_kota'],
            'kode_provinsi'  => $item['kode_provinsi'],
            'created_at'     => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, function ($item) {
            return self::make($item);
        });
    }
}
