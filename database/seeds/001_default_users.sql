-- ==============================================================================
-- Default Users Seed
-- Creates default admin and test users
-- ==============================================================================

-- Default Admin User
-- Email: admin@fortress.local
-- Password: FortressAdmin123!
INSERT INTO `users` (`first_name`, `last_name`, `email`, `password_hash`, `salt`, `role`, `status`, `trust_score`) VALUES
(
    'System',
    'Administrator',
    'admin@fortress.local',
    -- This is a placeholder hash - use actual Crypto::hashPassword() in production
    'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855',
    'placeholder_salt_replace_with_real_salt_on_first_run',
    'root',
    'active',
    100
);

-- Test User
-- Email: test@fortress.local
-- Password: TestUser123!
INSERT INTO `users` (`first_name`, `last_name`, `email`, `password_hash`, `salt`, `role`, `status`, `trust_score`) VALUES
(
    'Test',
    'User',
    'test@fortress.local',
    'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855',
    'placeholder_salt_replace_with_real_salt_on_first_run',
    'user',
    'active',
    75
);

-- NOTE: These are PLACEHOLDER passwords!
-- In production, generate real hashes using:
-- php -r "require 'app/bootstrap.php'; use App\Core\Security\Crypto; \$salt = Crypto::generateToken(64); echo Crypto::hashPassword('YourPassword', \$salt);"
