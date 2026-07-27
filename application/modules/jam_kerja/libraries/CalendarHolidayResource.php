<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class CalendarHolidayResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'             => (int) $item['id'],
            'tanggal'        => $item['tanggal'],
            'keterangan'     => $item['keterangan'],
            'kategori'       => $item['kategori'],
            'created_at'     => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
