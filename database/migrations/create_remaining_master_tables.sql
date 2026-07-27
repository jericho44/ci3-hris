-- ============================================================
-- Migration: Create Remaining Master Tables
-- Database target: MySQL / MariaDB (hris.dev)
-- ============================================================

-- 1. Table: termination_types
CREATE TABLE IF NOT EXISTS `termination_types` (
    `id`            INT                 NOT NULL AUTO_INCREMENT,
    `uuid`          VARCHAR(36)         NOT NULL,
    `name`          VARCHAR(100)        NOT NULL,
    `description`   VARCHAR(255)        NULL,
    `status`        CHAR(1)             NOT NULL DEFAULT '1',
    `created_at`    DATETIME            NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,
    `created_by`    VARCHAR(100)        NULL,
    `updated_by`    VARCHAR(100)        NULL,
    `deleted_by`    VARCHAR(100)        NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_termination_types_uuid` (`uuid`),
    UNIQUE KEY `uq_termination_types_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Table: termination_reasons
CREATE TABLE IF NOT EXISTS `termination_reasons` (
    `id`            INT                 NOT NULL AUTO_INCREMENT,
    `uuid`          VARCHAR(36)         NOT NULL,
    `name`          VARCHAR(100)        NOT NULL,
    `description`   VARCHAR(255)        NULL,
    `status`        CHAR(1)             NOT NULL DEFAULT '1',
    `created_at`    DATETIME            NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,
    `created_by`    VARCHAR(100)        NULL,
    `updated_by`    VARCHAR(100)        NULL,
    `deleted_by`    VARCHAR(100)        NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_termination_reasons_uuid` (`uuid`),
    UNIQUE KEY `uq_termination_reasons_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Table: compensation_types
CREATE TABLE IF NOT EXISTS `compensation_types` (
    `id`            INT                 NOT NULL AUTO_INCREMENT,
    `uuid`          VARCHAR(36)         NOT NULL,
    `name`          VARCHAR(100)        NOT NULL,
    `description`   VARCHAR(255)        NULL,
    `status`        CHAR(1)             NOT NULL DEFAULT '1',
    `created_at`    DATETIME            NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,
    `created_by`    VARCHAR(100)        NULL,
    `updated_by`    VARCHAR(100)        NULL,
    `deleted_by`    VARCHAR(100)        NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_compensation_types_uuid` (`uuid`),
    UNIQUE KEY `uq_compensation_types_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Table: award_types
CREATE TABLE IF NOT EXISTS `award_types` (
    `id`            INT                 NOT NULL AUTO_INCREMENT,
    `uuid`          VARCHAR(36)         NOT NULL,
    `name`          VARCHAR(100)        NOT NULL,
    `description`   VARCHAR(255)        NULL,
    `status`        CHAR(1)             NOT NULL DEFAULT '1',
    `created_at`    DATETIME            NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME            NULL ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`    DATETIME            NULL,
    `created_by`    VARCHAR(100)        NULL,
    `updated_by`    VARCHAR(100)        NULL,
    `deleted_by`    VARCHAR(100)        NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_award_types_uuid` (`uuid`),
    UNIQUE KEY `uq_award_types_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- INITIAL SEEDING DATA
-- ============================================================

-- Seed termination_types
INSERT INTO `termination_types` (`uuid`, `name`, `description`, `created_by`) VALUES
(UUID(), 'Resign / Mengundurkan Diri', 'Karyawan mengajukan pengunduran diri secara sukarela', 'SYSTEM_SEED'),
(UUID(), 'PHK (Pemutusan Hubungan Kerja)', 'Pemutusan hubungan kerja oleh pihak manajemen', 'SYSTEM_SEED'),
(UUID(), 'Pensiun', 'Memasuki usia pensiun atau purna tugas', 'SYSTEM_SEED'),
(UUID(), 'Habis Kontrak', 'Masa kerja kontrak berakhir dan tidak diperpanjang', 'SYSTEM_SEED'),
(UUID(), 'Meninggal Dunia', 'Karyawan meninggal dunia', 'SYSTEM_SEED')
ON DUPLICATE KEY UPDATE `description` = VALUES(`description`);

-- Seed termination_reasons
INSERT INTO `termination_reasons` (`uuid`, `name`, `description`, `created_by`) VALUES
(UUID(), 'Mendapatkan Pekerjaan Baru', 'Karyawan resign karena mendapatkan pekerjaan di tempat lain', 'SYSTEM_SEED'),
(UUID(), 'Kesehatan / Sakit', 'Karyawan resign karena kondisi kesehatan yang tidak memungkinkan', 'SYSTEM_SEED'),
(UUID(), 'Melanggar Peraturan Kerja (SP3)', 'PHK karena pelanggaran disiplin berat', 'SYSTEM_SEED'),
(UUID(), 'Memasuki Usia 55 Tahun (Pensiun)', 'Masa pensiun normal perusahaan', 'SYSTEM_SEED'),
(UUID(), 'Efisiensi Perusahaan', 'Pengurangan karyawan karena restrukturisasi organisasi', 'SYSTEM_SEED')
ON DUPLICATE KEY UPDATE `description` = VALUES(`description`);

-- Seed compensation_types
INSERT INTO `compensation_types` (`uuid`, `name`, `description`, `created_by`) VALUES
(UUID(), 'Gaji Pokok', 'Kompensasi dasar bulanan', 'SYSTEM_SEED'),
(UUID(), 'Tunjangan Transportasi', 'Tunjangan biaya transport karyawan', 'SYSTEM_SEED'),
(UUID(), 'Tunjangan Makan', 'Tunjangan makan harian karyawan', 'SYSTEM_SEED'),
(UUID(), 'Bonus Kinerja Tahunan', 'Apresiasi tahunan berdasarkan performa kerja', 'SYSTEM_SEED'),
(UUID(), 'Uang Lembur', 'Kompensasi kelebihan jam kerja', 'SYSTEM_SEED')
ON DUPLICATE KEY UPDATE `description` = VALUES(`description`);

-- Seed award_types
INSERT INTO `award_types` (`uuid`, `name`, `description`, `created_by`) VALUES
(UUID(), 'Karyawan Terbaik Bulanan (Employee of the Month)', 'Penghargaan performa luar biasa dalam sebulan', 'SYSTEM_SEED'),
(UUID(), 'Masa Bakti 10 Tahun (Long Service Award)', 'Penghargaan loyalitas kerja satu dekade', 'SYSTEM_SEED'),
(UUID(), 'Penghargaan Inovasi Terbaik', 'Diberikan kepada pencetus sistem/ide paling efisien', 'SYSTEM_SEED'),
(UUID(), 'Penghargaan Zero Accident', 'Diberikan kepada divisi dengan tingkat kecelakaan kerja nol', 'SYSTEM_SEED')
ON DUPLICATE KEY UPDATE `description` = VALUES(`description`);


-- ============================================================
-- REGISTER NEW MODULES TO ITEMS & ROLE PERMISSIONS
-- ============================================================

-- 1. Insert modular routes to items
INSERT INTO `items` (`name`, `controller`, `method`, `alias`, `type`, `is_menu`, `icon`, `status`) VALUES
('Master Organisasi', 'organisasi', 'index', 'Organisasi', 1, '1', 'bi bi-diagram-3', 'A'),
('Master Jabatan', 'jabatan', 'index', 'Jabatan', 1, '1', 'bi bi-person-badge', 'A'),
('Master Lokasi', 'lokasi', 'index', 'Lokasi', 1, '1', 'bi bi-geo-alt', 'A'),
('Master Business Partner', 'business_partner', 'index', 'Business Partner', 1, '1', 'bi bi-people', 'A'),
('Master Status', 'status', 'index', 'Status', 1, '1', 'bi bi-check-circle', 'A'),
('Master Pendidikan', 'pendidikan', 'index', 'Pendidikan', 1, '1', 'bi bi-book', 'A'),
('Master Perusahaan', 'perusahaan', 'index', 'Perusahaan', 1, '1', 'bi bi-building', 'A'),
('Master Jam Kerja & Libur', 'jam_kerja', 'index', 'Jam Kerja & Libur', 1, '1', 'bi bi-clock', 'A'),
('Master Terminasi', 'terminasi', 'index', 'Terminasi', 1, '1', 'bi bi-person-x', 'A'),
('Master Kompensasi & Penghargaan', 'kompensasi', 'index', 'Kompensasi & Penghargaan', 1, '1', 'bi bi-gift', 'A'),
('Manajemen Hak Akses', 'hak_akses', 'index', 'Manajemen Hak Akses', 1, '1', 'bi bi-shield-lock', 'A')
ON DUPLICATE KEY UPDATE `controller` = VALUES(`controller`), `alias` = VALUES(`alias`), `icon` = VALUES(`icon`);

-- 2. Map full access to Administrator (role_id = 1) for the new modules
INSERT INTO `role_items` (`role_id`, `item_id`, `is_select`, `is_create`, `is_update`, `is_delete`)
SELECT 1, id, 1, 1, 1, 1 
FROM items 
WHERE controller IN ('organisasi', 'jabatan', 'lokasi', 'business_partner', 'status', 'pendidikan', 'perusahaan', 'jam_kerja', 'terminasi', 'kompensasi', 'hak_akses')
ON DUPLICATE KEY UPDATE `is_select` = 1, `is_create` = 1, `is_update` = 1, `is_delete` = 1;

-- 3. Map full access to HRD (role_id = 3) for the new modules
INSERT INTO `role_items` (`role_id`, `item_id`, `is_select`, `is_create`, `is_update`, `is_delete`)
SELECT 3, id, 1, 1, 1, 1 
FROM items 
WHERE controller IN ('organisasi', 'jabatan', 'lokasi', 'business_partner', 'status', 'pendidikan', 'perusahaan', 'jam_kerja', 'terminasi', 'kompensasi', 'hak_akses')
ON DUPLICATE KEY UPDATE `is_select` = 1, `is_create` = 1, `is_update` = 1, `is_delete` = 1;

