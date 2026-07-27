<?php

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class CostCenterResource extends BaseResource
{
  public static function make($item): array
  {
    return [
      'id'                => (int) $item['id'],
      'kode_cost_center'  => $item['kode_cost_center'],
      'nama_cost_center'  => $item['nama_cost_center'],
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
