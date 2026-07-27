<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class EducationMajorResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'            => (int) $item['id'],
            'kode_jurusan'  => $item['kode_jurusan'],
            'nama_jurusan'  => $item['nama_jurusan'],
            'created_at'    => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
