-- ============================================================
-- Migration: Create Location Master Tables
-- Created: 2026-07-24
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- Run this file MANUALLY via phpMyAdmin or mysql CLI on database: hris
-- ============================================================


-- 1. Table: countries (Negara)
CREATE TABLE IF NOT EXISTS `countries` (
    `id`            BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_negara`   VARCHAR(10)         NOT NULL,
    `nama_negara`   VARCHAR(150)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`    VARCHAR(50)         NULL,
    `updated_by`    VARCHAR(50)         NULL,
    `deleted_by`    VARCHAR(50)         NULL,
    `created_at`    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_countries_kode` (`kode_negara`),
    INDEX `idx_countries_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data negara';


-- 2. Table: provinces (Provinsi)
CREATE TABLE IF NOT EXISTS `provinces` (
    `id`            BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_provinsi` VARCHAR(10)         NOT NULL,
    `nama_provinsi` VARCHAR(150)        NOT NULL,
    `kode_negara`   VARCHAR(10)         NULL,

    -- Audit & Soft Delete
    `created_by`    VARCHAR(50)         NULL,
    `updated_by`    VARCHAR(50)         NULL,
    `deleted_by`    VARCHAR(50)         NULL,
    `created_at`    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_provinces_kode` (`kode_provinsi`),
    INDEX `idx_provinces_negara` (`kode_negara`),
    INDEX `idx_provinces_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data provinsi';


-- 3. Table: cities (Kota / Kabupaten)
CREATE TABLE IF NOT EXISTS `cities` (
    `id`            BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_kota`     VARCHAR(10)         NOT NULL,
    `nama_kota`     VARCHAR(150)        NOT NULL,
    `kode_provinsi` VARCHAR(10)         NULL,

    -- Audit & Soft Delete
    `created_by`    VARCHAR(50)         NULL,
    `updated_by`    VARCHAR(50)         NULL,
    `deleted_by`    VARCHAR(50)         NULL,
    `created_at`    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cities_kode` (`kode_kota`),
    INDEX `idx_cities_provinsi` (`kode_provinsi`),
    INDEX `idx_cities_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data kota/kabupaten';


-- 4. Table: districts (Kecamatan)
CREATE TABLE IF NOT EXISTS `districts` (
    `id`                BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_kecamatan`    VARCHAR(10)         NOT NULL,
    `nama_kecamatan`    VARCHAR(150)        NOT NULL,
    `kode_kota`         VARCHAR(10)         NULL,

    -- Audit & Soft Delete
    `created_by`        VARCHAR(50)         NULL,
    `updated_by`        VARCHAR(50)         NULL,
    `deleted_by`        VARCHAR(50)         NULL,
    `created_at`        DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`        DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_districts_kode` (`kode_kecamatan`),
    INDEX `idx_districts_kota` (`kode_kota`),
    INDEX `idx_districts_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data kecamatan';


-- 5. Table: subdistricts (Kelurahan / Desa)
CREATE TABLE IF NOT EXISTS `subdistricts` (
    `id`                BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_kelurahan`    VARCHAR(10)         NOT NULL,
    `nama_kelurahan`    VARCHAR(150)        NOT NULL,
    `kode_kecamatan`    VARCHAR(10)         NULL,

    -- Audit & Soft Delete
    `created_by`        VARCHAR(50)         NULL,
    `updated_by`        VARCHAR(50)         NULL,
    `deleted_by`        VARCHAR(50)         NULL,
    `created_at`        DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`        DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_subdistricts_kode` (`kode_kelurahan`),
    INDEX `idx_subdistricts_kecamatan` (`kode_kecamatan`),
    INDEX `idx_subdistricts_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data kelurahan/desa';


-- 6. Table: work_locations (Lokasi Kerja)
CREATE TABLE IF NOT EXISTS `work_locations` (
    `id`            BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_lokasi`   VARCHAR(20)         NOT NULL,
    `nama_lokasi`   VARCHAR(200)        NOT NULL,
    `alamat`        TEXT                NULL,
    `kode_kota`     VARCHAR(10)         NULL,

    -- Audit & Soft Delete
    `created_by`    VARCHAR(50)         NULL,
    `updated_by`    VARCHAR(50)         NULL,
    `deleted_by`    VARCHAR(50)         NULL,
    `created_at`    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_work_locations_kode` (`kode_lokasi`),
    INDEX `idx_work_locations_kota` (`kode_kota`),
    INDEX `idx_work_locations_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data lokasi kerja';


-- 7. Table: tax_offices (Kantor Pajak / KPP)
CREATE TABLE IF NOT EXISTS `tax_offices` (
    `id`                BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_kpp`          VARCHAR(10)         NOT NULL,
    `nama_kpp`          VARCHAR(200)        NOT NULL,
    `kode_kota`         VARCHAR(10)         NULL,

    -- Audit & Soft Delete
    `created_by`        VARCHAR(50)         NULL,
    `updated_by`        VARCHAR(50)         NULL,
    `deleted_by`        VARCHAR(50)         NULL,
    `created_at`        DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`        DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_tax_offices_kode` (`kode_kpp`),
    INDEX `idx_tax_offices_kota` (`kode_kota`),
    INDEX `idx_tax_offices_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data kantor pajak (KPP)';
