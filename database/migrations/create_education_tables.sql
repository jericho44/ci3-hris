-- ============================================================
-- Migration: Create Education Master Tables (Pendidikan)
-- Created: 2026-07-24
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- Run this file MANUALLY via phpMyAdmin or mysql CLI on database: hris.dev
-- ============================================================

-- 1. Table: education_institutions (Lembaga Pendidikan)
CREATE TABLE IF NOT EXISTS `education_institutions` (
    `id`            BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_lembaga`  VARCHAR(50)         NOT NULL,
    `nama_lembaga`  VARCHAR(150)        NOT NULL,
    `alamat`        TEXT                NULL,

    -- Audit & Soft Delete
    `created_by`    VARCHAR(50)         NULL,
    `updated_by`    VARCHAR(50)         NULL,
    `deleted_by`    VARCHAR(50)         NULL,
    `created_at`    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_education_institutions_kode` (`kode_lembaga`),
    INDEX `idx_education_institutions_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data lembaga pendidikan';


-- 2. Table: education_levels (Tingkat Pendidikan)
CREATE TABLE IF NOT EXISTS `education_levels` (
    `id`            BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_tingkat`  VARCHAR(50)         NOT NULL,
    `nama_tingkat`  VARCHAR(100)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`    VARCHAR(50)         NULL,
    `updated_by`    VARCHAR(50)         NULL,
    `deleted_by`    VARCHAR(50)         NULL,
    `created_at`    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_education_levels_kode` (`kode_tingkat`),
    INDEX `idx_education_levels_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data tingkat pendidikan';


-- 3. Table: education_majors (Jurusan Pendidikan)
CREATE TABLE IF NOT EXISTS `education_majors` (
    `id`            BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_jurusan`  VARCHAR(50)         NOT NULL,
    `nama_jurusan`  VARCHAR(150)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`    VARCHAR(50)         NULL,
    `updated_by`    VARCHAR(50)         NULL,
    `deleted_by`    VARCHAR(50)         NULL,
    `created_at`    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_education_majors_kode` (`kode_jurusan`),
    INDEX `idx_education_majors_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data jurusan pendidikan';


-- 4. Table: education_faculties (Fakultas Pendidikan)
CREATE TABLE IF NOT EXISTS `education_faculties` (
    `id`             BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_fakultas`  VARCHAR(50)         NOT NULL,
    `nama_fakultas`  VARCHAR(150)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`     VARCHAR(50)         NULL,
    `updated_by`     VARCHAR(50)         NULL,
    `deleted_by`     VARCHAR(50)         NULL,
    `created_at`     DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`     DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_education_faculties_kode` (`kode_fakultas`),
    INDEX `idx_education_faculties_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data fakultas pendidikan';


-- 5. Table: education_titles (Gelar Pendidikan)
CREATE TABLE IF NOT EXISTS `education_titles` (
    `id`            BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_gelar`    VARCHAR(50)         NOT NULL,
    `nama_gelar`    VARCHAR(100)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`    VARCHAR(50)         NULL,
    `updated_by`    VARCHAR(50)         NULL,
    `deleted_by`    VARCHAR(50)         NULL,
    `created_at`    DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_education_titles_kode` (`kode_gelar`),
    INDEX `idx_education_titles_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data gelar pendidikan';
