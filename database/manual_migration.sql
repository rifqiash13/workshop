-- ============================================================
-- Migration: create_mechanics_table
-- ============================================================
CREATE TABLE IF NOT EXISTS `mechanics` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(255) NULL,
    `specialization` VARCHAR(255) NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Migration: add_mechanic_id_to_bookings_table
-- ============================================================
ALTER TABLE `bookings`
    ADD COLUMN `mechanic_id` BIGINT UNSIGNED NULL AFTER `admin_notes`,
    ADD CONSTRAINT `bookings_mechanic_id_foreign` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE SET NULL;

-- ============================================================
-- Migration: create_booking_messages_table
-- ============================================================
CREATE TABLE IF NOT EXISTS `booking_messages` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `booking_id` BIGINT UNSIGNED NOT NULL,
    `sender_type` ENUM('admin', 'user') NOT NULL,
    `sender_id` BIGINT UNSIGNED NULL,
    `message` TEXT NOT NULL,
    `read_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT `booking_messages_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `booking_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Migration: add_photos_to_booking_tracking_table
-- ============================================================
ALTER TABLE `booking_tracking`
    ADD COLUMN `photos` JSON NULL AFTER `description`;

-- ============================================================
-- Mark migrations as run in Laravel migrations table
-- ============================================================
INSERT IGNORE INTO `migrations` (`migration`, `batch`)
SELECT m.migration, (SELECT IFNULL(MAX(batch), 0) + 1 FROM migrations) as batch
FROM (
    SELECT '2026_04_28_142502_create_mechanics_table' as migration
    UNION SELECT '2026_04_28_142502_add_mechanic_id_to_bookings_table'
    UNION SELECT '2026_04_28_142503_create_booking_messages_table'
    UNION SELECT '2026_04_28_142503_add_photos_to_booking_tracking_table'
) m
WHERE m.migration NOT IN (SELECT migration FROM migrations);
