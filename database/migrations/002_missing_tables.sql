-- ==============================================================================
-- Adds: rate_limit_violations, behavioral_profiles, honeypot_triggers
-- ==============================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- Create rate_limit_violations table if not exists
CREATE TABLE IF NOT EXISTS `rate_limit_violations` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `identifier` VARCHAR(255) NOT NULL,
    `ip_address` VARCHAR(45),
    `endpoint` VARCHAR(255),
    `violation_count` INT DEFAULT 1,
    `blocked_until` TIMESTAMP NULL,
    `last_violation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_identifier` (`identifier`),
    INDEX `idx_ip` (`ip_address`),
    INDEX `idx_blocked_until` (`blocked_until`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Track rate limiting violations and temporary blocks';

-- Create behavioral_profiles table if not exists
CREATE TABLE IF NOT EXISTS `behavioral_profiles` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `session_id` VARCHAR(255) NOT NULL,
    `user_id` INT NULL,
    `mouse_entropy` FLOAT DEFAULT 0,
    `typing_pattern` JSON,
    `navigation_pattern` JSON,
    `scroll_pattern` JSON,
    `click_pattern` JSON,
    `trust_score` INT DEFAULT 50,
    `human_score` INT DEFAULT 0,
    `is_human_verified` BOOLEAN DEFAULT FALSE,
    `anomaly_count` INT DEFAULT 0,
    `last_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_session` (`session_id`),
    INDEX `idx_user` (`user_id`),
    INDEX `idx_trust_score` (`trust_score`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Store user behavioral analysis data';

-- Create honeypot_triggers table if not exists
CREATE TABLE IF NOT EXISTS `honeypot_triggers` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `ip_address` VARCHAR(45) NOT NULL,
    `user_agent` TEXT,
    `field_name` VARCHAR(100),
    `field_value` TEXT,
    `form_action` VARCHAR(255),
    `session_id` VARCHAR(255),
    `session_data` JSON,
    `fingerprint` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_ip` (`ip_address`),
    INDEX `idx_created_at` (`created_at`),
    INDEX `idx_session` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Log all honeypot field triggers';

-- Add indexes for performance on existing tables
ALTER TABLE `threat_detections` 
    ADD INDEX IF NOT EXISTS `idx_threat_level` (`threat_level`),
    ADD INDEX IF NOT EXISTS `idx_blocked` (`blocked`);

ALTER TABLE `users` 
    ADD INDEX IF NOT EXISTS `idx_status` (`status`),
    ADD INDEX IF NOT EXISTS `idx_trust_score` (`trust_score`),
    ADD INDEX IF NOT EXISTS `idx_registration_ip` (`registration_ip`);

SET FOREIGN_KEY_CHECKS = 1;

-- Insert default behavioral profiles for existing sessions
INSERT IGNORE INTO `behavioral_profiles` (`session_id`, `trust_score`, `human_score`)
SELECT DISTINCT session_id, 50, 0 
FROM `user_audit_logs` 
WHERE session_id IS NOT NULL;
