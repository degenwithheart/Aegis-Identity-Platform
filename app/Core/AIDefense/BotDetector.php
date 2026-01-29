<?php
namespace App\Core\AIDefense;

class BotDetector {
    protected $suspicionScore = 0;
    protected $indicators = [];
    
    // Known AI/Bot User-Agent patterns
    protected $botPatterns = [
        'bot', 'crawler', 'spider', 'scraper', 'curl', 'wget', 
        'python', 'go-http', 'java', 'axios', 'fetch', 'headless',
        'selenium', 'puppeteer', 'playwright', 'phantom', 'GPT',
        'Claude', 'ChatGPT', 'OpenAI', 'Anthropic', 'LLM'
    ];
    
    protected $aiRequestPatterns = [
        'automated', 'batch', 'bulk', 'mass', 'script', 'api'
    ];

    public function analyze($request) {
        $this->checkUserAgent($request);
        $this->checkHeaders($request);
        $this->checkBehavior($request);
        $this->checkTiming($request);
        $this->checkFingerprint($request);
        
        return [
            'is_bot' => $this->suspicionScore >= 50,
            'is_ai' => $this->suspicionScore >= 70,
            'score' => $this->suspicionScore,
            'indicators' => $this->indicators,
            'threat_level' => $this->getThreatLevel()
        ];
    }

    protected function checkUserAgent($request) {
        $ua = strtolower($request['HTTP_USER_AGENT'] ?? '');
        
        // Check for bot patterns
        foreach ($this->botPatterns as $pattern) {
            if (strpos($ua, $pattern) !== false) {
                $this->suspicionScore += 30;
                $this->indicators[] = "Bot pattern detected: $pattern";
                break;
            }
        }
        
        // Missing or generic user agent
        if (empty($ua) || strlen($ua) < 20) {
            $this->suspicionScore += 25;
            $this->indicators[] = "Suspicious or missing User-Agent";
        }
        
        // Check for AI-specific patterns
        foreach ($this->aiRequestPatterns as $pattern) {
            if (strpos($ua, $pattern) !== false) {
                $this->suspicionScore += 40;
                $this->indicators[] = "AI request pattern: $pattern";
            }
        }
    }

    protected function checkHeaders($request) {
        // Missing common browser headers
        $requiredHeaders = ['HTTP_ACCEPT', 'HTTP_ACCEPT_LANGUAGE', 'HTTP_ACCEPT_ENCODING'];
        $missingCount = 0;
        
        foreach ($requiredHeaders as $header) {
            if (empty($request[$header])) {
                $missingCount++;
            }
        }
        
        if ($missingCount > 0) {
            $this->suspicionScore += ($missingCount * 15);
            $this->indicators[] = "Missing $missingCount browser headers";
        }
        
        // Check for automation headers
        $automationHeaders = ['HTTP_X_AUTOMATED', 'HTTP_X_REQUESTED_WITH'];
        foreach ($automationHeaders as $header) {
            if (isset($request[$header])) {
                $this->suspicionScore += 35;
                $this->indicators[] = "Automation header detected";
            }
        }
    }

    protected function checkBehavior($request) {
        // Check request method patterns
        if (isset($_SESSION['request_methods'])) {
            $methods = $_SESSION['request_methods'];
            
            // Too many POST requests in short time
            if (count(array_filter($methods, fn($m) => $m === 'POST')) > 10) {
                $this->suspicionScore += 20;
                $this->indicators[] = "Excessive POST requests";
            }
        }
    }

    protected function checkTiming($request) {
        if (isset($_SESSION['last_request_time'])) {
            $timeSinceLastRequest = microtime(true) - $_SESSION['last_request_time'];
            
            // Requests too fast (< 100ms suggests automation)
            if ($timeSinceLastRequest < 0.1) {
                $this->suspicionScore += 30;
                $this->indicators[] = "Superhuman request speed";
            }
            
            // Perfectly consistent timing (suggests script)
            if (isset($_SESSION['request_timings'])) {
                $timings = $_SESSION['request_timings'];
                if (count($timings) > 5) {
                    $variance = $this->calculateVariance($timings);
                    if ($variance < 0.01) {
                        $this->suspicionScore += 25;
                        $this->indicators[] = "Robotic timing pattern";
                    }
                }
            }
        }
        
        $_SESSION['last_request_time'] = microtime(true);
    }

    protected function checkFingerprint($request) {
        // Canvas fingerprinting check
        if (!isset($_SESSION['canvas_fp']) && isset($_COOKIE['canvas_fp'])) {
            $_SESSION['canvas_fp'] = $_COOKIE['canvas_fp'];
        }
        
        // JavaScript execution check
        if (!isset($_SESSION['js_enabled']) && !isset($_COOKIE['js_verified'])) {
            $this->suspicionScore += 15;
            $this->indicators[] = "JavaScript not verified";
        }
    }

    protected function calculateVariance($values) {
        $mean = array_sum($values) / count($values);
        $variance = 0;
        foreach ($values as $value) {
            $variance += pow($value - $mean, 2);
        }
        return $variance / count($values);
    }

    protected function getThreatLevel() {
        if ($this->suspicionScore >= 80) return 'CRITICAL';
        if ($this->suspicionScore >= 60) return 'HIGH';
        if ($this->suspicionScore >= 40) return 'MEDIUM';
        if ($this->suspicionScore >= 20) return 'LOW';
        return 'SAFE';
    }
}
