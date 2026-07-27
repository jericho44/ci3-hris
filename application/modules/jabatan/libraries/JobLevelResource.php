<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class JobLevelResource extends BaseResource
{
  public static function make($item): array
  {
    return [
      'id'                  => (int) $item['id'],
      'kode_level_jabatan'  => $item['kode_level_jabatan'],
      'nama_level_jabatan'  => $item['nama_level_jabatan'],
      'created_at'          => $item['created_at']
    ];
  }

  public static function collection($data): array
  {
    return parent::collectionTransform($data, function ($item) {
      return self::make($item);
    });
  }
}
