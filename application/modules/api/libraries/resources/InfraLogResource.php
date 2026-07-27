<?php

require_once __DIR__ . '/BaseResource.php';

class InfraLogResource extends BaseResource
{
  public static function make($item)
  {
    return [
      'id' => (int) $item['id_log'],

      'hari' => date('d-m-Y', strtotime($item['hari'])),
      'jam' => $item['jam'],

      'temperatur' => $item['temperatur'],
      'humidity'   => $item['humidity'],

      'nama_karyawan'   => strtoupper($item['nama_karyawan']),
      'lantai'   => $item['lantai'],

    ];
  }

  public static function collection($data)
  {
    return parent::collectionTransform($data, function ($item) {
      return self::make($item);
    });
  }
}
