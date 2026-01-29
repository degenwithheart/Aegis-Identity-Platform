-- ==============================================================================
-- Additional Site Configuration
-- ==============================================================================

INSERT INTO `site_configurations` (`config_key`, `config_value`, `config_group`) VALUES
('site_name', 'Aegis Identity Platform', 'general'),
('site_description', 'AI-Resistant User Management', 'general'),
('max_login_attempts', '5', 'security'),
('lockout_duration', '300', 'security'),
('require_email_verification', '0', 'auth'),
('allow_password_reset', '1', 'auth'),
('session_timeout_warning', '300', 'security'),
('enable_2fa', '0', 'security'),
('log_retention_days', '90', 'system'),
('threat_auto_block', '1', 'ai_defense'),
('honeypot_auto_ban', '1', 'ai_defense'),
('behavioral_min_score', '40', 'ai_defense');
