<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class JobRequirementResource extends BaseResource
{
  public static function make($item): array
  {
    return [
      'id'                => (int) $item['id'],
      'kode_persyaratan'  => $item['kode_persyaratan'],
      'nama_persyaratan'  => $item['nama_persyaratan'],
      'created_at'        => $item['created_at']
    ];
  }

  public static function collection($data): array
  {
    return parent::collectionTransform($data, function ($item) {
      return self::make($item);
    });
  }
}
