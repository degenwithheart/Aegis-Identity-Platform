<?php
namespace App\Middleware;

use App\Core\AIDefense\BotDetector;
use App\Core\AIDefense\RateLimiter;
use App\Core\AIDefense\BehavioralAnalyzer;
use App\Core\AIDefense\FingerprintValidator;

class AIDefenseMiddleware {
    protected $botDetector;
    protected $rateLimiter;
    protected $behavioralAnalyzer;
    protected $fingerprintValidator;
    
    public function __construct() {
        $this->botDetector = new BotDetector();
        $this->rateLimiter = new RateLimiter();
        $this->behavioralAnalyzer = new BehavioralAnalyzer();
        $this->fingerprintValidator = new FingerprintValidator();
    }

    public function handle($request) {
        // 1. Rate Limiting Check
        $identifier = $this->getIdentifier($request);
        $rateLimit = $this->rateLimiter->check($identifier);
        
        if (!$rateLimit['allowed']) {
            $this->logThreat('rate_limit', $rateLimit);
            return $this->blockResponse($rateLimit['reason'], 429);
        }
        
        // 2. Bot Detection
        $botAnalysis = $this->botDetector->analyze($_SERVER);
        
        if ($botAnalysis['is_bot']) {
            $this->logThreat('bot_detected', $botAnalysis);
            
            if ($botAnalysis['threat_level'] === 'CRITICAL') {
                return $this->blockResponse('Access denied', 403);
            }
            
            // Require additional verification for suspicious requests
            if (!isset($_SESSION['challenge_passed']) || 
                (time() - $_SESSION['challenge_passed']) > 3600) {
                return $this->challengeResponse();
            }
        }
        
        // 3. Behavioral Analysis
        $behavioral = $this->behavioralAnalyzer->analyze();
        
        if (!$behavioral['is_human'] && $behavioral['confidence'] < 50) {
            $this->logThreat('behavioral_anomaly', $behavioral);
            
            if (!isset($_SESSION['fingerprint_verified'])) {
                return $this->requireFingerprint();
            }
        }
        
        // 4. Record this request for future analysis
        $this->recordRequest($request);
        
        // Add security headers
        $this->addSecurityHeaders();
        
        return true;
    }

    protected function getIdentifier($request) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        return hash('sha256', $ip . $ua);
    }

    protected function blockResponse($reason, $code = 403) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode([
            'error' => $reason,
            'code' => $code,
            'timestamp' => time()
        ]);
        exit;
    }

    protected function challengeResponse() {
        // Redirect to challenge page
        header('Location: /challenge?reason=verification_required');
        exit;
    }

    protected function requireFingerprint() {
        header('Location: /verify?reason=fingerprint_required');
        exit;
    }

    protected function logThreat($type, $data) {
        $logFile = __DIR__ . '/../../storage/threats/threats.log';
        $entry = json_encode([
            'type' => $type,
            'timestamp' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'data' => $data
        ]) . "\n";
        
        file_put_contents($logFile, $entry, FILE_APPEND);
    }

    protected function recordRequest($request) {
        if (!isset($_SESSION['request_history'])) {
            $_SESSION['request_history'] = [];
        }
        
        $_SESSION['request_history'][] = [
            'time' => microtime(true),
            'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
            'path' => $_SERVER['REQUEST_URI'] ?? '/',
        ];
        
        // Keep only last 20 requests
        if (count($_SESSION['request_history']) > 20) {
            array_shift($_SESSION['request_history']);
        }
    }

    protected function addSecurityHeaders() {
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }
}
