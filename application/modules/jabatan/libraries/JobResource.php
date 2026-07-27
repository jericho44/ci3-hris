<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class JobResource extends BaseResource
{
  public static function make($item): array
  {
    return [
      'id'                  => (int) $item['id'],
      'kode_jabatan'        => $item['kode_jabatan'],
      'nama_jabatan'        => $item['nama_jabatan'],
      'kode_level_jabatan'  => $item['kode_level_jabatan'],
      'kode_jabatan_atasan' => $item['kode_jabatan_atasan'],
      'kode_org'            => $item['kode_org'],
      'kode_perusahaan'     => $item['kode_perusahaan'],
      'kode_eselon'         => $item['kode_eselon'],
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
