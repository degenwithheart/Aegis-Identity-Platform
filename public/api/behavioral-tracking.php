<?php
/**
 * API ENDPOINT: Behavioral Tracking
 * Receives behavioral data from JavaScript tracker
 */

require_once __DIR__ . '/../../app/bootstrap.php';

use App\Core\Database\Connection;
use App\Core\Database\QueryBuilder;

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get JSON payload
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

try {
    $pdo = Connection::getInstance();
    $qb = new QueryBuilder($pdo);
    
    // Extract behavioral metrics
    $mouseEntropy = $data['mouseEntropy']['avgDistance'] ?? 0;
    $humanScore = $data['humanScore']['score'] ?? 0;
    $typingPattern = json_encode($data['typingPattern'] ?? []);
    $interactions = json_encode($data['interactions'] ?? []);
    
    // Calculate trust score based on human score
    $trustScore = min(100, max(0, $humanScore));
    
    // Insert or update behavioral profile
    $sessionId = session_id();
    $userId = $_SESSION['user_id'] ?? null;
    
    // Check if profile exists
    $existing = $qb->table('behavioral_profiles')
        ->where('session_id', '=', $sessionId)
        ->limit(1)
        ->get();
    
    if (!empty($existing)) {
        // Update existing profile
        $qb->table('behavioral_profiles')
            ->where('session_id', '=', $sessionId)
            ->update([
                'mouse_entropy' => $mouseEntropy,
                'typing_pattern' => $typingPattern,
                'navigation_pattern' => $interactions,
                'human_score' => $humanScore,
                'trust_score' => $trustScore,
                'is_human_verified' => $humanScore >= 70 ? 1 : 0
            ]);
    } else {
        // Create new profile
        $qb->table('behavioral_profiles')->insert([
            'session_id' => $sessionId,
            'user_id' => $userId,
            'mouse_entropy' => $mouseEntropy,
            'typing_pattern' => $typingPattern,
            'navigation_pattern' => $interactions,
            'human_score' => $humanScore,
            'trust_score' => $trustScore,
            'is_human_verified' => $humanScore >= 70 ? 1 : 0
        ]);
    }
    
    // Log low-score sessions as potential threats
    if ($humanScore < 40) {
        $qb->table('threat_detections')->insert([
            'threat_type' => 'low_behavioral_score',
            'threat_level' => 'MEDIUM',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'fingerprint' => $_COOKIE['fp_hash'] ?? null,
            'indicators' => json_encode([
                'human_score' => $humanScore,
                'reasons' => $data['humanScore']['reasons'] ?? []
            ])
        ]);
    }
    
    echo json_encode([
        'success' => true,
        'human_score' => $humanScore,
        'trust_score' => $trustScore,
        'verified' => $humanScore >= 70
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error', 'message' => $e->getMessage()]);
}
