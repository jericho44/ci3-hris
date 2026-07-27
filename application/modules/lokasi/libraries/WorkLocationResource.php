<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class WorkLocationResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'           => (int) $item['id'],
            'kode_lokasi'  => $item['kode_lokasi'],
            'nama_lokasi'  => $item['nama_lokasi'],
            'alamat'       => $item['alamat'],
            'kode_kota'    => $item['kode_kota'],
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
