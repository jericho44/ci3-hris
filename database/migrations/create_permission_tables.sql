-- ============================================================
-- Migration: Create Roles, Items, & Role Permissions Master Tables
-- Adapted from Microsoft SQL Server DDL to MySQL/MariaDB
-- Compatible with hris.dev MySQL database
-- ============================================================

-- 1. Table: roles
CREATE TABLE IF NOT EXISTS `roles` (
    `id`            INT                 NOT NULL AUTO_INCREMENT,
    `name`          VARCHAR(100)        NOT NULL,
    `description`   VARCHAR(255)        NULL,
    `status`        CHAR(1)             NOT NULL DEFAULT '1',
    `created_at`    DATETIME            NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `created_by`    INT                 NULL,
    `updated_by`    INT                 NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_roles_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 2. Table: items
CREATE TABLE IF NOT EXISTS `items` (
    `id`                    INT                 NOT NULL AUTO_INCREMENT,
    `name`                  VARCHAR(100)        NOT NULL,
    `absent_type_group_id`  INT                 NULL,
    `controller`            VARCHAR(100)        NULL,
    `method`                VARCHAR(100)        NULL,
    `count_model`           VARCHAR(255)        NULL,
    `icon`                  VARCHAR(50)         NULL,
    `created_at`            DATETIME            NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `created_by`            INT                 NULL,
    `updated_by`            INT                 NULL,
    `status`                CHAR(1)             NOT NULL DEFAULT '1',
    `type`                  INT                 NULL,
    `is_menu`               CHAR(1)             NULL DEFAULT '1',
    `alias`                 VARCHAR(100)        NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_items_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 3. Table: role_items
CREATE TABLE IF NOT EXISTS `role_items` (
    `role_id`       INT                 NOT NULL,
    `item_id`       INT                 NOT NULL,
    `is_select`     DECIMAL(1,0)        NULL DEFAULT 0,
    `is_create`     DECIMAL(1,0)        NULL DEFAULT 0,
    `is_update`     DECIMAL(1,0)        NULL DEFAULT 0,
    `is_delete`     DECIMAL(1,0)        NULL DEFAULT 0,
    `created_at`    DATETIME            NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `created_by`    INT                 NULL,
    `updated_by`    INT                 NULL,

    PRIMARY KEY (`role_id`, `item_id`),
    CONSTRAINT `FK_role_items_items` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `FK_role_items_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 4. Table: role_maps
CREATE TABLE IF NOT EXISTS `role_maps` (
    `id`            INT                 NOT NULL AUTO_INCREMENT,
    `kodejabatan`   VARCHAR(20)         NOT NULL,
    `role_id`       INT                 NOT NULL,
    `created_at`    DATETIME            NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `created_by`    INT                 NULL,
    `updated_by`    INT                 NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_role_maps_kodejabatan` (`kodejabatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- INITIAL SEEDING DATA (MySQL Syntax)
-- ============================================================

-- Seed Roles
INSERT INTO `roles` (`id`, `name`, `description`, `status`) VALUES
(1, 'Administrator', 'Super Admin dengan akses penuh', '1'),
(2, 'Employee', 'Staf Karyawan biasa', '1'),
(3, 'HRD', 'Human Resource Department', '1'),
(14, 'Keuangan', 'Divisi Keuangan', '1'),
(18, 'VP', 'Vice President', '1'),
(19, 'Direktur', 'Direktur Perusahaan', '1'),
(20, 'Keuangan Admin', 'Admin Keuangan', '1')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `description` = VALUES(`description`);

-- Seed Items (Menu & Routes, type 1 = MASTER)
INSERT INTO `items` (`id`, `name`, `controller`, `method`, `alias`, `type`, `is_menu`, `icon`, `status`) VALUES
(1, 'Dashboard', 'dashboard', 'index', 'Dashboard', 1, '1', 'fas fa-home', '1'),
(2, 'Organisasi', 'organisasi', 'index', 'Organisasi', 1, '1', 'bi bi-diagram-3', '1'),
(3, 'Jabatan', 'jabatan', 'index', 'Jabatan', 1, '1', 'bi bi-person-badge', '1'),
(4, 'Lokasi', 'lokasi', 'index', 'Lokasi', 1, '1', 'bi bi-geo-alt', '1'),
(5, 'Business Partner', 'business_partner', 'index', 'Business Partner', 1, '1', 'bi bi-people', '1'),
(6, 'Status', 'status', 'index', 'Status', 1, '1', 'bi bi-check-circle', '1'),
(7, 'Pendidikan', 'pendidikan', 'index', 'Pendidikan', 1, '1', 'bi bi-book', '1'),
(8, 'Perusahaan', 'perusahaan', 'index', 'Perusahaan', 1, '1', 'bi bi-building', '1'),
(9, 'Jam Kerja & Libur', 'jam_kerja', 'index', 'Jam Kerja & Libur', 1, '1', 'bi bi-clock', '1')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `controller` = VALUES(`controller`), `method` = VALUES(`method`), `alias` = VALUES(`alias`), `type` = VALUES(`type`), `is_menu` = VALUES(`is_menu`), `icon` = VALUES(`icon`);

-- Seed Role Items for Administrator (Role ID: 1) - Access to all items
INSERT INTO `role_items` (`role_id`, `item_id`, `is_select`, `is_create`, `is_update`, `is_delete`) VALUES
(1, 1, 1, 1, 1, 1),
(1, 2, 1, 1, 1, 1),
(1, 3, 1, 1, 1, 1),
(1, 4, 1, 1, 1, 1),
(1, 5, 1, 1, 1, 1),
(1, 6, 1, 1, 1, 1),
(1, 7, 1, 1, 1, 1),
(1, 8, 1, 1, 1, 1),
(1, 9, 1, 1, 1, 1)
ON DUPLICATE KEY UPDATE `is_select` = 1, `is_create` = 1, `is_update` = 1, `is_delete` = 1;

-- Seed Role Items for HRD (Role ID: 3) - Access to all items
INSERT INTO `role_items` (`role_id`, `item_id`, `is_select`, `is_create`, `is_update`, `is_delete`) VALUES
(3, 1, 1, 1, 1, 1),
(3, 2, 1, 1, 1, 1),
(3, 3, 1, 1, 1, 1),
(3, 4, 1, 1, 1, 1),
(3, 5, 1, 1, 1, 1),
(3, 6, 1, 1, 1, 1),
(3, 7, 1, 1, 1, 1),
(3, 8, 1, 1, 1, 1),
(3, 9, 1, 1, 1, 1)
ON DUPLICATE KEY UPDATE `is_select` = 1, `is_create` = 1, `is_update` = 1, `is_delete` = 1;

-- Seed Role Items for Employee (Role ID: 2) - Dashboard only
INSERT INTO `role_items` (`role_id`, `item_id`, `is_select`, `is_create`, `is_update`, `is_delete`) VALUES
(2, 1, 1, 0, 0, 0)
ON DUPLICATE KEY UPDATE `is_select` = 1;
