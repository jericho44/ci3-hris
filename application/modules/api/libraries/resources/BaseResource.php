<?php

/**
 * BaseResource
 *
 * Kelas dasar untuk semua API Resource transformer.
 * Resource berfungsi untuk men-transform data mentah dari model/database
 * menjadi format response API yang terstandar.
 *
 * Cara pakai:
 *   class UserResource extends BaseResource {
 *     public static function make($item) { return [...]; }
 *     public static function collection($data) {
 *       return parent::collectionTransform($data, fn($item) => self::make($item));
 *     }
 *   }
 */
abstract class BaseResource
{
    /**
     * Transform satu item data.
     * Wajib diimplementasikan oleh subclass.
     *
     * @param  array $item
     * @return array
     */
    abstract public static function make(array $item): array;

    /**
     * Transform koleksi/array data menggunakan callback.
     *
     * @param  array    $data
     * @param  callable $callback
     * @return array
     */
    protected static function collectionTransform(array $data, callable $callback): array
    {
        return array_map($callback, $data);
    }
}
