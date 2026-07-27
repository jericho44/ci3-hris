<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class EducationInstitutionResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'            => (int) $item['id'],
            'kode_lembaga'  => $item['kode_lembaga'],
            'nama_lembaga'  => $item['nama_lembaga'],
            'alamat'        => $item['alamat'],
            'created_at'    => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
