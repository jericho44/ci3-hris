-- ============================================================
-- Migration: Create Master Tables for Organisasi & Jabatan
-- Created: 2026-07-23
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

-- 1. Table: job_levels (Level Jabatan)
CREATE TABLE IF NOT EXISTS `job_levels` (
    `id`                    BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_level_jabatan`    VARCHAR(50)         NOT NULL,
    `nama_level_jabatan`    VARCHAR(100)        NOT NULL,
    
    -- Audit & Soft Delete
    `created_by`            VARCHAR(50)         NULL,
    `updated_by`            VARCHAR(50)         NULL,
    `deleted_by`            VARCHAR(50)         NULL,
    `created_at`            DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`            DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_job_levels_kode` (`kode_level_jabatan`),
    INDEX `idx_job_levels_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data level jabatan';


-- 2. Table: org_levels (Level Organisasi)
CREATE TABLE IF NOT EXISTS `org_levels` (
    `id`                    BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_level_org`        VARCHAR(50)         NOT NULL,
    `nama_level_org`        VARCHAR(100)        NOT NULL,
    
    -- Audit & Soft Delete
    `created_by`            VARCHAR(50)         NULL,
    `updated_by`            VARCHAR(50)         NULL,
    `deleted_by`            VARCHAR(50)         NULL,
    `created_at`            DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`            DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_org_levels_kode` (`kode_level_org`),
    INDEX `idx_org_levels_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data level organisasi';


-- 3. Table: organizations (Organisasi)
CREATE TABLE IF NOT EXISTS `organizations` (
    `id`                    BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_org`              VARCHAR(50)         NOT NULL,
    `nama_org`              VARCHAR(150)        NOT NULL,
    `kode_induk_org`        VARCHAR(50)         NULL,
    `kode_level_org`        VARCHAR(50)         NULL,
    `struktur_so_pdf`       VARCHAR(255)        NULL,
    
    -- Audit & Soft Delete
    `created_by`            VARCHAR(50)         NULL,
    `updated_by`            VARCHAR(50)         NULL,
    `deleted_by`            VARCHAR(50)         NULL,
    `created_at`            DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`            DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_organizations_kode` (`kode_org`),
    INDEX `idx_organizations_deleted_at` (`deleted_at`),
    INDEX `idx_organizations_parent` (`kode_induk_org`),
    INDEX `idx_organizations_level` (`kode_level_org`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data organisasi/departemen';


-- 4. Table: cost_centers (Cost Center)
CREATE TABLE IF NOT EXISTS `cost_centers` (
    `id`                    BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_cost_center`      VARCHAR(50)         NOT NULL,
    `nama_cost_center`      VARCHAR(150)        NOT NULL,
    
    -- Audit & Soft Delete
    `created_by`            VARCHAR(50)         NULL,
    `updated_by`            VARCHAR(50)         NULL,
    `deleted_by`            VARCHAR(50)         NULL,
    `created_at`            DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`            DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cost_centers_kode` (`kode_cost_center`),
    INDEX `idx_cost_centers_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data cost center';


-- 5. Table: jobs (Jabatan)
CREATE TABLE IF NOT EXISTS `jobs` (
    `id`                    BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_jabatan`          VARCHAR(50)         NOT NULL,
    `nama_jabatan`          VARCHAR(150)        NOT NULL,
    `kode_level_jabatan`    VARCHAR(50)         NULL,
    `kode_jabatan_atasan`   VARCHAR(50)         NULL,
    `kode_org`              VARCHAR(50)         NULL,
    `kode_perusahaan`       VARCHAR(50)         NULL,
    `kode_eselon`           VARCHAR(50)         NULL,
    
    -- Audit & Soft Delete
    `created_by`            VARCHAR(50)         NULL,
    `updated_by`            VARCHAR(50)         NULL,
    `deleted_by`            VARCHAR(50)         NULL,
    `created_at`            DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`            DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_jobs_kode` (`kode_jabatan`),
    INDEX `idx_jobs_deleted_at` (`deleted_at`),
    INDEX `idx_jobs_level` (`kode_level_jabatan`),
    INDEX `idx_jobs_parent` (`kode_jabatan_atasan`),
    INDEX `idx_jobs_org` (`kode_org`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data jabatan';


-- 6. Table: job_requirements (Jenis Persyaratan Jabatan)
CREATE TABLE IF NOT EXISTS `job_requirements` (
    `id`                    BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_persyaratan`      VARCHAR(50)         NOT NULL,
    `nama_persyaratan`      VARCHAR(150)        NOT NULL,
    
    -- Audit & Soft Delete
    `created_by`            VARCHAR(50)         NULL,
    `updated_by`            VARCHAR(50)         NULL,
    `deleted_by`            VARCHAR(50)         NULL,
    `created_at`            DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`            DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_job_requirements_kode` (`kode_persyaratan`),
    INDEX `idx_job_requirements_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data jenis persyaratan jabatan';
