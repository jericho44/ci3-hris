-- ============================================================
-- Migration: Create Business Partner Master Tables
-- Created: 2026-07-24
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- Run this file MANUALLY via phpMyAdmin or mysql CLI on database: hris
-- ============================================================


-- 1. Table: religions (Agama)
CREATE TABLE IF NOT EXISTS `religions` (
    `id`            BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_agama`    VARCHAR(10)         NOT NULL,
    `nama_agama`    VARCHAR(100)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`    VARCHAR(50)         NULL,
    `updated_by`    VARCHAR(50)         NULL,
    `deleted_by`    VARCHAR(50)         NULL,
    `created_at`    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_religions_kode` (`kode_agama`),
    INDEX `idx_religions_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data agama';


-- 2. Table: family_relations (Hubungan Keluarga)
CREATE TABLE IF NOT EXISTS `family_relations` (
    `id`                BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_hubungan`     VARCHAR(10)         NOT NULL,
    `nama_hubungan`     VARCHAR(100)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`        VARCHAR(50)         NULL,
    `updated_by`        VARCHAR(50)         NULL,
    `deleted_by`        VARCHAR(50)         NULL,
    `created_at`        DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`        DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_family_relations_kode` (`kode_hubungan`),
    INDEX `idx_family_relations_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data hubungan keluarga';


-- 3. Table: business_partners (Business Partner / Mitra / Kontak)
CREATE TABLE IF NOT EXISTS `business_partners` (
    `id`                BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_bpartner`     VARCHAR(20)         NOT NULL,
    `nama_bpartner`     VARCHAR(200)        NOT NULL,
    `jenis_bpartner`    VARCHAR(50)         NULL COMMENT 'Misal: VENDOR, CUSTOMER, dll',
    `alamat`            TEXT                NULL,
    `telepon`           VARCHAR(30)         NULL,
    `email`             VARCHAR(100)        NULL,

    -- Audit & Soft Delete
    `created_by`        VARCHAR(50)         NULL,
    `updated_by`        VARCHAR(50)         NULL,
    `deleted_by`        VARCHAR(50)         NULL,
    `created_at`        DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`        DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_business_partners_kode` (`kode_bpartner`),
    INDEX `idx_business_partners_jenis` (`jenis_bpartner`),
    INDEX `idx_business_partners_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data business partner / mitra';


-- 4. Table: document_categories (Kategori Dokumen)
CREATE TABLE IF NOT EXISTS `document_categories` (
    `id`                BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_kategori`     VARCHAR(20)         NOT NULL,
    `nama_kategori`     VARCHAR(150)        NOT NULL,
    `keterangan`        VARCHAR(255)        NULL,

    -- Audit & Soft Delete
    `created_by`        VARCHAR(50)         NULL,
    `updated_by`        VARCHAR(50)         NULL,
    `deleted_by`        VARCHAR(50)         NULL,
    `created_at`        DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`        DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_document_categories_kode` (`kode_kategori`),
    INDEX `idx_document_categories_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data kategori dokumen karyawan';
