<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class EducationTitleResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'            => (int) $item['id'],
            'kode_gelar'    => $item['kode_gelar'],
            'nama_gelar'    => $item['nama_gelar'],
            'created_at'    => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
