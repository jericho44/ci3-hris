<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'modules/api/libraries/resources/BaseResource.php';

class TerminationReasonResource extends BaseResource
{
    public static function make($item): array
    {
        return [
            'id'          => (int) $item['id'],
            'uuid'        => $item['uuid'],
            'name'        => $item['name'],
            'description' => $item['description'],
            'status'      => $item['status'],
            'created_at'  => $item['created_at']
        ];
    }

    public static function collection($data): array
    {
        return parent::collectionTransform($data, fn($item) => self::make($item));
    }
}
