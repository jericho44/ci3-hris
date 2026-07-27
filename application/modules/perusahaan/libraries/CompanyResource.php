<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class CompanyResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'                => (int) $item['id'],
            'kode_perusahaan'   => $item['kode_perusahaan'],
            'nama_perusahaan'   => $item['nama_perusahaan'],
            'kode_badan_usaha'  => $item['kode_badan_usaha'],
            'alamat'            => $item['alamat'],
            'telepon'           => $item['telepon'],
            'email'             => $item['email'],
            'created_at'        => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
