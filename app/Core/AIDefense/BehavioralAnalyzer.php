<?php
namespace App\Core\AIDefense;

class BehavioralAnalyzer {
    protected $sessionKey = 'behavioral_profile';
    
    public function analyze() {
        if (!isset($_SESSION[$this->sessionKey])) {
            $_SESSION[$this->sessionKey] = [
                'mouse_movements' => [],
                'key_timings' => [],
                'scroll_patterns' => [],
                'form_fill_speed' => [],
                'page_views' => [],
                'interaction_count' => 0
            ];
        }
        
        $profile = $_SESSION[$this->sessionKey];
        $anomalies = [];
        
        // Analyze mouse movement (should have some variance)
        if (empty($profile['mouse_movements'])) {
            $anomalies[] = 'No mouse movement detected';
        }
        
        // Analyze form filling patterns
        if (!empty($profile['form_fill_speed'])) {
            $avgSpeed = array_sum($profile['form_fill_speed']) / count($profile['form_fill_speed']);
            
            // Too fast suggests automation (< 50ms per field)
            if ($avgSpeed < 50) {
                $anomalies[] = 'Superhuman form filling speed';
            }
            
            // Too consistent suggests bot
            $variance = $this->calculateVariance($profile['form_fill_speed']);
            if ($variance < 10) {
                $anomalies[] = 'Robotic consistency in typing';
            }
        }
        
        // Analyze page navigation
        if (!empty($profile['page_views'])) {
            $timeBetweenPages = [];
            for ($i = 1; $i < count($profile['page_views']); $i++) {
                $timeBetweenPages[] = $profile['page_views'][$i] - $profile['page_views'][$i-1];
            }
            
            if (!empty($timeBetweenPages)) {
                $avgTime = array_sum($timeBetweenPages) / count($timeBetweenPages);
                
                // Too fast page navigation
                if ($avgTime < 1) {
                    $anomalies[] = 'Rapid page navigation';
                }
            }
        }
        
        // Check for lack of natural interaction
        if ($profile['interaction_count'] < 3 && count($profile['page_views']) > 5) {
            $anomalies[] = 'Low interaction to page view ratio';
        }
        
        return [
            'is_human' => empty($anomalies),
            'confidence' => $this->calculateConfidence($anomalies),
            'anomalies' => $anomalies,
            'profile' => $profile
        ];
    }

    public function recordMouseMovement($x, $y, $timestamp) {
        $_SESSION[$this->sessionKey]['mouse_movements'][] = [
            'x' => $x,
            'y' => $y,
            'time' => $timestamp
        ];
        
        // Keep only last 50 movements
        if (count($_SESSION[$this->sessionKey]['mouse_movements']) > 50) {
            array_shift($_SESSION[$this->sessionKey]['mouse_movements']);
        }
    }

    public function recordKeyTiming($field, $duration) {
        $_SESSION[$this->sessionKey]['key_timings'][] = $duration;
        $_SESSION[$this->sessionKey]['form_fill_speed'][] = $duration;
    }

    public function recordInteraction() {
        $_SESSION[$this->sessionKey]['interaction_count']++;
    }

    public function recordPageView() {
        $_SESSION[$this->sessionKey]['page_views'][] = microtime(true);
    }

    protected function calculateVariance($values) {
        if (empty($values)) return 0;
        $mean = array_sum($values) / count($values);
        $variance = 0;
        foreach ($values as $value) {
            $variance += pow($value - $mean, 2);
        }
        return $variance / count($values);
    }

    protected function calculateConfidence($anomalies) {
        $baseConfidence = 100;
        $penaltyPerAnomaly = 15;
        return max(0, $baseConfidence - (count($anomalies) * $penaltyPerAnomaly));
    }
}
