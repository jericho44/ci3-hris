<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class EmployeeStatusResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'                   => (int) $item['id'],
            'kode_status_karyawan' => $item['kode_status_karyawan'],
            'nama_status_karyawan' => $item['nama_status_karyawan'],
            'created_at'           => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
