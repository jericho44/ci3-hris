-- ============================================================
-- Migration: Create Company Master Tables (Perusahaan)
-- Created: 2026-07-24
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- Run this file MANUALLY via phpMyAdmin or mysql CLI on database: hris.dev
-- ============================================================

-- 1. Table: business_entities (Badan Usaha)
CREATE TABLE IF NOT EXISTS `business_entities` (
    `id`                 BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_badan_usaha`   VARCHAR(50)         NOT NULL,
    `nama_badan_usaha`   VARCHAR(100)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`         VARCHAR(50)         NULL,
    `updated_by`         VARCHAR(50)         NULL,
    `deleted_by`         VARCHAR(50)         NULL,
    `created_at`         DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`         DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`         DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_business_entities_kode` (`kode_badan_usaha`),
    INDEX `idx_business_entities_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data jenis badan usaha (PT, CV, dll)';


-- 2. Table: companies (Perusahaan)
CREATE TABLE IF NOT EXISTS `companies` (
    `id`                 BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_perusahaan`    VARCHAR(50)         NOT NULL,
    `nama_perusahaan`    VARCHAR(150)        NOT NULL,
    `kode_badan_usaha`   VARCHAR(50)         NULL,
    `alamat`             TEXT                NULL,
    `telepon`            VARCHAR(30)         NULL,
    `email`              VARCHAR(100)        NULL,

    -- Audit & Soft Delete
    `created_by`         VARCHAR(50)         NULL,
    `updated_by`         VARCHAR(50)         NULL,
    `deleted_by`         VARCHAR(50)         NULL,
    `created_at`         DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`         DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`         DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_companies_kode` (`kode_perusahaan`),
    INDEX `idx_companies_deleted_at` (`deleted_at`),
    INDEX `idx_companies_badan_usaha` (`kode_badan_usaha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data perusahaan';
