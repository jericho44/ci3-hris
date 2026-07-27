-- ============================================================
-- Migration: Create Work Hour & Holiday Master Tables (Jam Kerja & Kalender Libur)
-- Created: 2026-07-24
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- Run this file MANUALLY via phpMyAdmin or mysql CLI on database: hris.dev
-- ============================================================

-- 1. Table: work_hours (Paket Jam Kerja)
CREATE TABLE IF NOT EXISTS `work_hours` (
    `id`             BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_jam_kerja` VARCHAR(50)         NOT NULL,
    `nama_jam_kerja` VARCHAR(150)        NOT NULL,
    `jam_masuk`      TIME                NOT NULL,
    `jam_pulang`     TIME                NOT NULL,

    -- Audit & Soft Delete
    `created_by`     VARCHAR(50)         NULL,
    `updated_by`     VARCHAR(50)         NULL,
    `deleted_by`     VARCHAR(50)         NULL,
    `created_at`     DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`     DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_work_hours_kode` (`kode_jam_kerja`),
    INDEX `idx_work_hours_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data paket jam kerja';


-- 2. Table: special_work_hours (Jam Kerja Khusus)
CREATE TABLE IF NOT EXISTS `special_work_hours` (
    `id`                    BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_jam_kerja_khusus` VARCHAR(50)         NOT NULL,
    `nama_jam_kerja_khusus` VARCHAR(150)        NOT NULL,
    `tanggal`               DATE                NOT NULL,
    `jam_masuk`             TIME                NOT NULL,
    `jam_pulang`            TIME                NOT NULL,

    -- Audit & Soft Delete
    `created_by`            VARCHAR(50)         NULL,
    `updated_by`            VARCHAR(50)         NULL,
    `deleted_by`            VARCHAR(50)         NULL,
    `created_at`            DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`            DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_special_work_hours_kode` (`kode_jam_kerja_khusus`),
    INDEX `idx_special_work_hours_deleted_at` (`deleted_at`),
    INDEX `idx_special_work_hours_tanggal` (`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data jam kerja khusus';


-- 3. Table: calendar_holidays (Kalender Libur)
CREATE TABLE IF NOT EXISTS `calendar_holidays` (
    `id`             BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `tanggal`        DATE                NOT NULL,
    `keterangan`     VARCHAR(255)        NOT NULL,
    `kategori`       VARCHAR(50)         NULL COMMENT 'LIBUR_NASIONAL, CUTI_BERSAMA, dll',

    -- Audit & Soft Delete
    `created_by`     VARCHAR(50)         NULL,
    `updated_by`     VARCHAR(50)         NULL,
    `deleted_by`     VARCHAR(50)         NULL,
    `created_at`     DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`     DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_calendar_holidays_tanggal` (`tanggal`),
    INDEX `idx_calendar_holidays_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data kalender hari libur';
