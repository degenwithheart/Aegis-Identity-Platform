<?php
namespace App\Core\AIDefense;

class FingerprintValidator {
    
    public function generateChallenge() {
        $challenge = [
            'canvas' => bin2hex(random_bytes(16)),
            'audio' => bin2hex(random_bytes(16)),
            'webgl' => bin2hex(random_bytes(16)),
            'timestamp' => time()
        ];
        
        $_SESSION['fp_challenge'] = $challenge;
        return $challenge;
    }

    public function validate($response) {
        if (!isset($_SESSION['fp_challenge'])) {
            return ['valid' => false, 'reason' => 'No challenge initiated'];
        }
        
        $challenge = $_SESSION['fp_challenge'];
        $anomalies = [];
        
        // Check if response was too fast (< 100ms suggests pre-computed)
        $responseTime = time() - $challenge['timestamp'];
        if ($responseTime < 1) {
            $anomalies[] = 'Response too fast';
        }
        
        // Validate canvas fingerprint exists and has entropy
        if (empty($response['canvas'])) {
            $anomalies[] = 'Missing canvas fingerprint';
        } elseif (strlen($response['canvas']) < 32) {
            $anomalies[] = 'Canvas fingerprint too short';
        }
        
        // Check for common bot fingerprints
        $knownBotFingerprints = $this->loadKnownBotFingerprints();
        if (isset($response['canvas']) && in_array($response['canvas'], $knownBotFingerprints)) {
            $anomalies[] = 'Known bot fingerprint detected';
        }
        
        // Validate WebGL
        if (empty($response['webgl'])) {
            $anomalies[] = 'Missing WebGL fingerprint';
        }
        
        // Check fingerprint consistency
        if (isset($_SESSION['stored_fingerprint'])) {
            if ($_SESSION['stored_fingerprint'] !== $response['canvas']) {
                $anomalies[] = 'Fingerprint inconsistency';
            }
        } else {
            $_SESSION['stored_fingerprint'] = $response['canvas'] ?? null;
        }
        
        return [
            'valid' => empty($anomalies),
            'anomalies' => $anomalies,
            'confidence' => $this->calculateConfidence($anomalies)
        ];
    }

    protected function loadKnownBotFingerprints() {
        // In production, load from database
        return [
            'headless_chrome_default',
            'selenium_webdriver',
            'puppeteer_default'
        ];
    }

    protected function calculateConfidence($anomalies) {
        return max(0, 100 - (count($anomalies) * 20));
    }
}
