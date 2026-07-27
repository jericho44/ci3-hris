<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class PayrollStatusResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'                  => (int) $item['id'],
            'kode_status_payroll' => $item['kode_status_payroll'],
            'nama_status_payroll' => $item['nama_status_payroll'],
            'created_at'          => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
