<?php
namespace App\Repositories;

use App\Core\Database\QueryBuilder;
use App\Core\Database\Connection;

class UserRepository {
    protected $qb;

    public function __construct() {
        $pdo = Connection::getInstance();
        $this->qb = new QueryBuilder($pdo);
    }

    public function findByEmail($email) {
        $results = $this->qb->table('users')->where('email', '=', $email)->limit(1)->get();
        return $results[0] ?? null;
    }

    public function create(array $data) {
        return $this->qb->table('users')->insert($data);
    }

    public function updateStatus($userId, $status) {
        return $this->qb->table('users')->where('id', '=', $userId)->update(['status' => $status]);
    }

    public function updateTrustScore($userId, $score) {
        return $this->qb->table('users')->where('id', '=', $userId)->update(['trust_score' => $score]);
    }

    public function updateLastLogin($userId, $ip) {
        return $this->qb->table('users')->where('id', '=', $userId)->update([
            'last_login_at' => date('Y-m-d H:i:s'),
            'last_login_ip' => $ip
        ]);
    }

    public function getAllActive() {
        return $this->qb->table('users')->where('status', '=', 'active')->get();
    }
}
