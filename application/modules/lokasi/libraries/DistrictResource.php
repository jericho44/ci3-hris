<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class DistrictResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'              => (int) $item['id'],
            'kode_kecamatan'  => $item['kode_kecamatan'],
            'nama_kecamatan'  => $item['nama_kecamatan'],
            'kode_kota'       => $item['kode_kota'],
            'created_at'      => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, function ($item) {
            return self::make($item);
        });
    }
}
