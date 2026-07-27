<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class OrgLevelResource extends BaseResource
{
  public static function make($item): array
  {
    return [
      'id'              => (int) $item['id'],
      'kode_level_org'  => $item['kode_level_org'],
      'nama_level_org'  => $item['nama_level_org'],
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
