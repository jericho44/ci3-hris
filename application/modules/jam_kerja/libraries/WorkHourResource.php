<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class WorkHourResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'             => (int) $item['id'],
            'kode_jam_kerja' => $item['kode_jam_kerja'],
            'nama_jam_kerja' => $item['nama_jam_kerja'],
            'jam_masuk'      => $item['jam_masuk'],
            'jam_pulang'     => $item['jam_pulang'],
            'created_at'     => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
