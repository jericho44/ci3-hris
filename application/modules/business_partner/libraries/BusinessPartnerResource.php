<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class BusinessPartnerResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'              => (int) $item['id'],
            'kode_bpartner'   => $item['kode_bpartner'],
            'nama_bpartner'   => $item['nama_bpartner'],
            'jenis_bpartner'  => $item['jenis_bpartner'],
            'alamat'          => $item['alamat'],
            'telepon'         => $item['telepon'],
            'email'           => $item['email'],
            'created_at'      => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
