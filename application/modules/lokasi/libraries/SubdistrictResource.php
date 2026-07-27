<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class SubdistrictResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'               => (int) $item['id'],
            'kode_kelurahan'   => $item['kode_kelurahan'],
            'nama_kelurahan'   => $item['nama_kelurahan'],
            'kode_kecamatan'   => $item['kode_kecamatan'],
            'created_at'       => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, function ($item) {
            return self::make($item);
        });
    }
}
