<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class SpecialWorkHourResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'                    => (int) $item['id'],
            'kode_jam_kerja_khusus' => $item['kode_jam_kerja_khusus'],
            'nama_jam_kerja_khusus' => $item['nama_jam_kerja_khusus'],
            'tanggal'               => $item['tanggal'],
            'jam_masuk'             => $item['jam_masuk'],
            'jam_pulang'            => $item['jam_pulang'],
            'created_at'            => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
