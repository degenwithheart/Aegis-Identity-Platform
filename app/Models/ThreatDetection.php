<?php
namespace App\Models;

class ThreatDetection extends Model {
    protected $table = 'threat_detections';
    
    /**
     * Log threat
     */
    public function logThreat($type, $level, $data = []) {
        return $this->create([
            'threat_type' => $type,
            'threat_level' => $level,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'fingerprint' => $_SESSION['stored_fingerprint'] ?? null,
            'indicators' => json_encode($data)
        ]);
    }
    
    /**
     * Get recent threats
     */
    public function getRecent($hours = 24) {
        return $this->qb->table($this->table)
            ->where('created_at', '>', date('Y-m-d H:i:s', time() - ($hours * 3600)))
            ->orderBy('created_at', 'DESC')
            ->get();
    }
}
