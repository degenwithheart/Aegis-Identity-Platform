<?php
namespace App\Services;

use App\Repositories\UserRepository;
use App\Core\Security\Crypto;
use App\Core\AIDefense\BotDetector;
use App\Core\AIDefense\Honeypot;

class AuthService {
    protected $userRepo;
    protected $botDetector;
    protected $honeypot;

    public function __construct(UserRepository $userRepo) {
        $this->userRepo = $userRepo;
        $this->botDetector = new BotDetector();
        $this->honeypot = new Honeypot();
    }

    public function registerUser(array $data) {
        // Check honeypot
        $honeypotCheck = $this->honeypot->check($data);
        if ($honeypotCheck['is_bot']) {
            $this->logSecurityEvent('honeypot_triggered', $honeypotCheck);
            throw new \Exception('Registration failed');
        }
        
        // Check bot patterns
        $botAnalysis = $this->botDetector->analyze($_SERVER);
        if ($botAnalysis['is_bot'] && $botAnalysis['threat_level'] === 'CRITICAL') {
            $this->logSecurityEvent('bot_registration_attempt', $botAnalysis);
            throw new \Exception('Registration failed');
        }
        
        // Proceed with registration
        $salt = Crypto::generateToken(64);
        $hashedPassword = Crypto::hashPassword($data['password'], $salt);
        
        $userId = $this->userRepo->create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password_hash' => $hashedPassword,
            'salt' => $salt,
            'status' => 'active',
            'registration_ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'registration_fingerprint' => $_SESSION['stored_fingerprint'] ?? null
        ]);
        
        $this->logSecurityEvent('user_registered', ['user_id' => $userId]);
        
        return $userId;
    }

    public function attemptLogin($email, $password) {
        // Rate limiting per email
        if (isset($_SESSION['login_attempts'][$email])) {
            $attempts = $_SESSION['login_attempts'][$email];
            if ($attempts['count'] >= 5 && time() - $attempts['last_attempt'] < 300) {
                throw new \Exception('Too many login attempts. Try again in 5 minutes.');
            }
        }
        
        $user = $this->userRepo->findByEmail($email);
        if (!$user) {
            $this->recordFailedAttempt($email);
            return false;
        }

        if (Crypto::verifyPassword($password, $user['salt'], $user['password_hash'])) {
            // Check for suspicious login patterns
            if ($this->detectSuspiciousLogin($user)) {
                $this->logSecurityEvent('suspicious_login', ['user_id' => $user['id']]);
                // Require additional verification
                $_SESSION['requires_2fa'] = true;
                return 'requires_verification';
            }
            
            $this->createSession($user);
            $this->clearLoginAttempts($email);
            $this->logSecurityEvent('login_success', ['user_id' => $user['id']]);
            return true;
        }
        
        $this->recordFailedAttempt($email);
        return false;
    }

    protected function detectSuspiciousLogin($user) {
        // Check for login from new location/device
        if (isset($user['last_login_ip']) && isset($_SERVER['REMOTE_ADDR'])) {
            if ($user['last_login_ip'] !== $_SERVER['REMOTE_ADDR']) {
                // Different IP - check if different country/region
                // In production, use GeoIP database
                return true;
            }
        }
        
        // Check for impossible travel
        if (isset($user['last_login_at'])) {
            $timeSinceLastLogin = time() - strtotime($user['last_login_at']);
            if ($timeSinceLastLogin < 300) { // Less than 5 minutes
                // Could indicate account sharing or credential theft
                return true;
            }
        }
        
        return false;
    }

    protected function recordFailedAttempt($email) {
        if (!isset($_SESSION['login_attempts'][$email])) {
            $_SESSION['login_attempts'][$email] = ['count' => 0, 'last_attempt' => 0];
        }
        
        $_SESSION['login_attempts'][$email]['count']++;
        $_SESSION['login_attempts'][$email]['last_attempt'] = time();
        
        $this->logSecurityEvent('failed_login', ['email' => $email]);
    }

    protected function clearLoginAttempts($email) {
        unset($_SESSION['login_attempts'][$email]);
    }

    private function createSession($user) {
        // Regenerate session ID to prevent fixation
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_full_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['fingerprint'] = md5($_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
        $_SESSION['last_activity'] = time();
        $_SESSION['login_time'] = time();
        $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }

    protected function logSecurityEvent($event, $data) {
        $logFile = __DIR__ . '/../../storage/logs/security.log';
        $entry = json_encode([
            'event' => $event,
            'timestamp' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'session_id' => session_id(),
            'data' => $data
        ]) . "\n";
        
        file_put_contents($logFile, $entry, FILE_APPEND);
    }
}
