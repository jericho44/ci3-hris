<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class EducationLevelResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'            => (int) $item['id'],
            'kode_tingkat'  => $item['kode_tingkat'],
            'nama_tingkat'  => $item['nama_tingkat'],
            'created_at'    => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
