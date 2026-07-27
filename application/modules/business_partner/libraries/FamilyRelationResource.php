<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class FamilyRelationResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'              => (int) $item['id'],
            'kode_hubungan'   => $item['kode_hubungan'],
            'nama_hubungan'   => $item['nama_hubungan'],
            'created_at'      => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
