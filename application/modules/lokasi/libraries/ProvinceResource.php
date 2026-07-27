<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class ProvinceResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'             => (int) $item['id'],
            'kode_provinsi'  => $item['kode_provinsi'],
            'nama_provinsi'  => $item['nama_provinsi'],
            'kode_negara'    => $item['kode_negara'],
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
