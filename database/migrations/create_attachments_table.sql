-- ============================================================
-- Migration: Create attachments table
-- Created: 2026-07-23
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

CREATE TABLE IF NOT EXISTS `attachments` (
    `id`                    BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `uuid`                  CHAR(36)            NOT NULL,

    -- Polymorphic relationship
    `attachmentable_type`   VARCHAR(100)        NULL        COMMENT 'Nama entitas pemilik (misal: users, products)',
    `attachmentable_id`     BIGINT UNSIGNED     NULL        COMMENT 'ID entitas pemilik',

    -- File metadata
    `collection_name`       VARCHAR(100)        NOT NULL    DEFAULT 'default'  COMMENT 'Nama koleksi/kategori file',
    `file_name`             VARCHAR(255)        NOT NULL    COMMENT 'Nama file unik di storage',
    `original_name`         VARCHAR(255)        NOT NULL    COMMENT 'Nama file asli saat diupload',
    `mime_type`             VARCHAR(100)        NOT NULL    COMMENT 'MIME type file',
    `extension`             VARCHAR(20)         NOT NULL    COMMENT 'Ekstensi file tanpa titik',
    `size`                  BIGINT UNSIGNED     NOT NULL    COMMENT 'Ukuran file dalam bytes',
    `checksum`              VARCHAR(64)         NULL        COMMENT 'MD5 checksum file',

    -- Media-specific metadata
    `width`                 INT UNSIGNED        NULL        COMMENT 'Lebar gambar/video (pixels)',
    `height`                INT UNSIGNED        NULL        COMMENT 'Tinggi gambar/video (pixels)',
    `duration`              INT UNSIGNED        NULL        COMMENT 'Durasi audio/video (detik)',

    -- Storage info
    `disk`                  VARCHAR(50)         NOT NULL    DEFAULT 'local'    COMMENT 'Driver storage: local, minio, s3',
    `path`                  VARCHAR(500)        NOT NULL    COMMENT 'Relative path di storage',
    `url`                   VARCHAR(500)        NULL        COMMENT 'URL publik file',

    -- Audit
    `uploaded_by`           BIGINT UNSIGNED     NOT NULL    COMMENT 'ID user yang mengupload',
    `created_at`            DATETIME            NOT NULL,
    `updated_at`            DATETIME            NULL,
    `deleted_at`            DATETIME            NULL        COMMENT 'Soft delete timestamp',

    -- Constraints
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_attachments_uuid` (`uuid`),

    -- Indexes
    INDEX `idx_attachments_attachmentable`  (`attachmentable_type`, `attachmentable_id`),
    INDEX `idx_attachments_collection`      (`collection_name`),
    INDEX `idx_attachments_mime_type`       (`mime_type`),
    INDEX `idx_attachments_uploaded_by`     (`uploaded_by`),
    INDEX `idx_attachments_created_at`      (`created_at`),
    INDEX `idx_attachments_deleted_at`      (`deleted_at`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Tabel terpusat untuk semua file attachment (polymorphic)';
