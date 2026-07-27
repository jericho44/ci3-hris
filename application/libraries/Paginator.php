<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Paginator
 *
 * Library CI3 untuk standar paginasi sesuai Global Engineering Rules.
 *
 * Cara pakai di controller:
 *
 *   $this->load->library('Paginator');
 *
 *   $page     = get_page();        // dari query_helper
 *   $per_page = get_per_page();    // dari query_helper
 *   $total    = $this->m_user->count_all();
 *
 *   $paginator = new Paginator($total, $per_page, $page);
 *   $data      = $this->m_user->get_all($per_page, $paginator->offset());
 *
 *   return $this->json_paginate(true, 'Success',
 *       UserResource::collection($data),
 *       $paginator->toArray()
 *   );
 */
class Paginator
{
    /** @var int Total record */
    private $total;

    /** @var int Jumlah item per halaman */
    private $per_page;

    /** @var int Halaman saat ini */
    private $current_page;

    /** @var int Total halaman */
    private $last_page;

    /** @var int|null Record pertama pada halaman ini */
    private $from;

    /** @var int|null Record terakhir pada halaman ini */
    private $to;

    /** Batas maksimum per_page */
    const MAX_PER_PAGE     = 100;

    /** Default per_page */
    const DEFAULT_PER_PAGE = 10;

    /**
     * @param int $total        Total record dari database
     * @param int $per_page     Jumlah item per halaman
     * @param int $current_page Halaman saat ini (1-indexed)
     */
    public function __construct(int $total, int $per_page = self::DEFAULT_PER_PAGE, int $current_page = 1)
    {
        $this->total        = max(0, $total);
        $this->per_page     = $this->_sanitize_per_page($per_page);
        $this->current_page = max(1, $current_page);
        $this->last_page    = $this->total > 0
            ? (int) ceil($this->total / $this->per_page)
            : 1;

        // Pastikan current_page tidak melebihi last_page
        if ($this->current_page > $this->last_page) {
            $this->current_page = $this->last_page;
        }

        // Hitung from & to
        if ($this->total === 0) {
            $this->from = null;
            $this->to   = null;
        } else {
            $this->from = (($this->current_page - 1) * $this->per_page) + 1;
            $this->to   = min($this->from + $this->per_page - 1, $this->total);
        }
    }

    /**
     * Hitung offset untuk query database.
     *
     * @return int
     */
    public function offset(): int
    {
        return ($this->current_page - 1) * $this->per_page;
    }

    /**
     * Apakah ada halaman berikutnya?
     *
     * @return bool
     */
    public function has_next(): bool
    {
        return $this->current_page < $this->last_page;
    }

    /**
     * Apakah ada halaman sebelumnya?
     *
     * @return bool
     */
    public function has_previous(): bool
    {
        return $this->current_page > 1;
    }

    /**
     * Kembalikan data paginasi dalam format array standar.
     * Sesuai Global Engineering Rules rule 116.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'current_page'  => $this->current_page,
            'last_page'     => $this->last_page,
            'per_page'      => $this->per_page,
            'total'         => $this->total,
            'from'          => $this->from,
            'to'            => $this->to,
            'has_next'      => $this->has_next(),
            'has_previous'  => $this->has_previous(),
        ];
    }

    /**
     * Getter: current_page
     */
    public function current_page(): int { return $this->current_page; }

    /**
     * Getter: per_page
     */
    public function per_page(): int { return $this->per_page; }

    /**
     * Getter: last_page
     */
    public function last_page(): int { return $this->last_page; }

    /**
     * Getter: total
     */
    public function total(): int { return $this->total; }

    // =========================================================================
    // Private
    // =========================================================================

    /**
     * Sanitasi nilai per_page: min 1, max MAX_PER_PAGE.
     */
    private function _sanitize_per_page(int $per_page): int
    {
        if ($per_page < 1)                    return self::DEFAULT_PER_PAGE;
        if ($per_page > self::MAX_PER_PAGE)   return self::MAX_PER_PAGE;
        return $per_page;
    }
}
