<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class OrgResource extends BaseResource
{
  public static function make($item): array
  {
    return [
      'id'              => (int) $item['id'],
      'kode_org'        => $item['kode_org'],
      'nama_org'        => $item['nama_org'],
      'kode_induk_org'  => $item['kode_induk_org'],
      'kode_level_org'  => $item['kode_level_org'],
      'struktur_so_pdf' => $item['struktur_so_pdf'],
      'created_at'      => $item['created_at']
    ];
  }

  public static function collection($data): array
  {
    return parent::collectionTransform($data, function ($item) {
      return self::make($item);
    });
  }
}
