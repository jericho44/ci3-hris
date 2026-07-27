<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class EducationFacultyResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'             => (int) $item['id'],
            'kode_fakultas'  => $item['kode_fakultas'],
            'nama_fakultas'  => $item['nama_fakultas'],
            'created_at'     => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
