<?php
namespace App\Models;

class User extends Model {
    protected $table = 'users';
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        $results = $this->qb->table($this->table)
            ->where('email', '=', $email)
            ->limit(1)
            ->get();
        
        return $results[0] ?? null;
    }
    
    /**
     * Get active users
     */
    public function getActive() {
        return $this->qb->table($this->table)
            ->where('status', '=', 'active')
            ->get();
    }
    
    /**
     * Update trust score
     */
    public function updateTrustScore($userId, $score) {
        return $this->update($userId, ['trust_score' => $score]);
    }
}
