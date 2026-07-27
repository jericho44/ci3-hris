<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * query_helper
 *
 * Helper untuk standar query parameter di semua list endpoint.
 * Sesuai Global Engineering Rules rule 122-123.
 *
 * Query params yang didukung:
 *   ?page=1
 *   ?per_page=10
 *   ?search=keyword
 *   ?sort=created_at
 *   ?order=desc
 *   ?status=active
 *   ?created_from=2026-01-01
 *   ?created_to=2026-12-31
 */

if (! function_exists('get_page')) {
    /**
     * Ambil nomor halaman dari query string.
     * Default: 1, minimum: 1.
     *
     * @return int
     */
    function get_page(): int
    {
        $CI   = &get_instance();
        $page = (int) $CI->input->get('page', TRUE);
        return max(1, $page);
    }
}

if (! function_exists('get_per_page')) {
    /**
     * Ambil jumlah item per halaman dari query string.
     * Default: 10, Maximum: 100 (sesuai rule 114).
     *
     * @param int $default Default per_page
     * @param int $max     Maximum per_page
     * @return int
     */
    function get_per_page(int $default = 10, int $max = 100): int
    {
        $CI       = &get_instance();
        $per_page = (int) $CI->input->get('per_page', TRUE);

        if ($per_page < 1)    return $default;
        if ($per_page > $max) return $max;

        return $per_page;
    }
}

if (! function_exists('get_sort')) {
    /**
     * Ambil kolom sort dan arah urutan dari query string.
     * Default: created_at DESC (sesuai rule 123).
     *
     * @param array  $allowed_columns  Whitelist kolom yang boleh di-sort
     * @param string $default_column   Kolom default
     * @param string $default_order    Arah default: 'ASC' atau 'DESC'
     * @return array ['column' => '...', 'order' => '...']
     */
    function get_sort(
        array  $allowed_columns  = [],
        string $default_column   = 'created_at',
        string $default_order    = 'DESC'
    ): array {
        $CI     = &get_instance();
        $sort   = $CI->input->get('sort', TRUE);
        $order  = strtoupper($CI->input->get('order', TRUE) ?? '');

        // Validasi order direction
        if (! in_array($order, ['ASC', 'DESC'])) {
            $order = $default_order;
        }

        // Validasi kolom sort (whitelist)
        if (! empty($allowed_columns) && ! in_array($sort, $allowed_columns)) {
            $sort = $default_column;
        }

        if (empty($sort)) {
            $sort = $default_column;
        }

        return [
            'column' => $sort,
            'order'  => $order,
        ];
    }
}

if (! function_exists('get_search')) {
    /**
     * Ambil keyword pencarian dari query string.
     *
     * @param int $max_length Panjang maksimum keyword (default: 255)
     * @return string|null
     */
    function get_search(int $max_length = 255): ?string
    {
        $CI     = &get_instance();
        $search = $CI->input->get('search', TRUE);

        if (empty($search)) return null;

        return substr(trim($search), 0, $max_length);
    }
}

if (! function_exists('get_status_filter')) {
    /**
     * Ambil filter status dari query string.
     *
     * @param array $allowed  Whitelist nilai status yang diizinkan
     * @return string|null
     */
    function get_status_filter(array $allowed = []): ?string
    {
        $CI     = &get_instance();
        $status = $CI->input->get('status', TRUE);

        if (empty($status)) return null;

        if (! empty($allowed) && ! in_array($status, $allowed)) {
            return null;
        }

        return $status;
    }
}

if (! function_exists('get_date_range')) {
    /**
     * Ambil filter rentang tanggal dari query string.
     *
     * @return array ['from' => 'Y-m-d'|null, 'to' => 'Y-m-d'|null]
     */
    function get_date_range(): array
    {
        $CI   = &get_instance();
        $from = $CI->input->get('created_from', TRUE);
        $to   = $CI->input->get('created_to', TRUE);

        // Validasi format tanggal Y-m-d
        $validate = function ($date): ?string {
            if (empty($date)) return null;
            $d = DateTime::createFromFormat('Y-m-d', $date);
            return ($d && $d->format('Y-m-d') === $date) ? $date : null;
        };

        return [
            'from' => $validate($from),
            'to'   => $validate($to),
        ];
    }
}

if (! function_exists('validate_pagination_params')) {
    /**
     * Validasi parameter paginasi.
     * Return array errors jika tidak valid (untuk json_validation).
     *
     * @return array  Kosong jika valid, berisi error jika tidak valid
     */
    function validate_pagination_params(): array
    {
        $CI       = &get_instance();
        $errors   = [];

        $page     = $CI->input->get('page', TRUE);
        $per_page = $CI->input->get('per_page', TRUE);

        if ($page !== null && (! is_numeric($page) || (int) $page < 1)) {
            $errors['page'] = 'Parameter page harus berupa angka positif';
        }

        if ($per_page !== null && (! is_numeric($per_page) || (int) $per_page < 1)) {
            $errors['per_page'] = 'Parameter per_page harus berupa angka positif';
        }

        return $errors;
    }
}
