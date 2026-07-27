-- ============================================================
-- Migration: Create Status Master Tables (Jenis Karyawan, Status Kawin, Status Payroll)
-- Created: 2026-07-24
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- Run this file MANUALLY via phpMyAdmin or mysql CLI on database: hris.dev
-- ============================================================

-- 1. Table: employee_statuses (Jenis / Status Karyawan)
CREATE TABLE IF NOT EXISTS `employee_statuses` (
    `id`                    BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_status_karyawan`  VARCHAR(50)         NOT NULL,
    `nama_status_karyawan`  VARCHAR(100)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`            VARCHAR(50)         NULL,
    `updated_by`            VARCHAR(50)         NULL,
    `deleted_by`            VARCHAR(50)         NULL,
    `created_at`            DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`            DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_employee_statuses_kode` (`kode_status_karyawan`),
    INDEX `idx_employee_statuses_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data jenis/status karyawan';


-- 2. Table: marital_statuses (Status Kawin / Pernikahan)
CREATE TABLE IF NOT EXISTS `marital_statuses` (
    `id`                BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_status_kawin` VARCHAR(50)         NOT NULL,
    `nama_status_kawin` VARCHAR(100)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`        VARCHAR(50)         NULL,
    `updated_by`        VARCHAR(50)         NULL,
    `deleted_by`        VARCHAR(50)         NULL,
    `created_at`        DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`        DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_marital_statuses_kode` (`kode_status_kawin`),
    INDEX `idx_marital_statuses_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data status perkawinan';


-- 3. Table: payroll_statuses (Status Payroll)
CREATE TABLE IF NOT EXISTS `payroll_statuses` (
    `id`                    BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `kode_status_payroll`  VARCHAR(50)         NOT NULL,
    `nama_status_payroll`  VARCHAR(100)        NOT NULL,

    -- Audit & Soft Delete
    `created_by`            VARCHAR(50)         NULL,
    `updated_by`            VARCHAR(50)         NULL,
    `deleted_by`            VARCHAR(50)         NULL,
    `created_at`            DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`            DATETIME            NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_payroll_statuses_kode` (`kode_status_payroll`),
    INDEX `idx_payroll_statuses_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master data status payroll';
