<?php
/**
 * API ENDPOINT: Fingerprint Registration
 * Receives and stores browser fingerprints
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

if (!$data || !isset($data['hash'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

try {
    $pdo = Connection::getInstance();
    $qb = new QueryBuilder($pdo);
    
    $hash = $data['hash'];
    $fingerprint = json_encode($data['fingerprint'] ?? []);
    $sessionId = session_id();
    
    // Store fingerprint in session
    $_SESSION['stored_fingerprint'] = $hash;
    $_SESSION['fingerprint_verified'] = true;
    
    // Update or create behavioral profile with fingerprint
    $existing = $qb->table('behavioral_profiles')
        ->where('session_id', '=', $sessionId)
        ->limit(1)
        ->get();
    
    if (!empty($existing)) {
        // Update with fingerprint data
        $qb->table('behavioral_profiles')
            ->where('session_id', '=', $sessionId)
            ->update([
                'trust_score' => 60, // Boost trust score for verified fingerprint
            ]);
    } else {
        // Create profile with fingerprint
        $qb->table('behavioral_profiles')->insert([
            'session_id' => $sessionId,
            'user_id' => $_SESSION['user_id'] ?? null,
            'trust_score' => 60,
            'human_score' => 50,
            'typing_pattern' => '{}',
            'navigation_pattern' => '{}'
        ]);
    }
    
    // Update user record if logged in
    if (isset($_SESSION['user_id'])) {
        $qb->table('users')
            ->where('id', '=', $_SESSION['user_id'])
            ->update([
                'registration_fingerprint' => $hash
            ]);
    }
    
    echo json_encode([
        'success' => true,
        'hash' => $hash,
        'verified' => true
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}
