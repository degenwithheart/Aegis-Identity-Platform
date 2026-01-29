<?php
namespace App\Core\AIDefense;

/**
 * Redis-based Rate Limiter (Production-grade)
 * Requires: php-redis extension
 * Install: sudo apt install php-redis
 */
class RedisRateLimiter {
    protected $redis;
    protected $limits = [
        'per_minute' => 20,
        'per_hour' => 500,
        'per_day' => 5000
    ];
    protected $prefix = 'fortress:ratelimit:';

    public function __construct($host = '127.0.0.1', $port = 6379) {
        if (!class_exists('Redis')) {
            throw new \Exception('Redis extension not installed. Use RateLimiter.php instead or install php-redis.');
        }
        
        $this->redis = new \Redis();
        $this->redis->connect($host, $port);
    }

    public function check($identifier) {
        $now = time();
        $key = $this->prefix . $identifier;
        
        // Check if blocked
        $blockedUntil = $this->redis->get($key . ':blocked');
        if ($blockedUntil && $blockedUntil > $now) {
            return [
                'allowed' => false,
                'reason' => 'Rate limit exceeded',
                'blocked_for' => $blockedUntil - $now,
                'retry_after' => $blockedUntil - $now
            ];
        }
        
        // Increment counters
        $minuteKey = $key . ':minute:' . floor($now / 60);
        $hourKey = $key . ':hour:' . floor($now / 3600);
        $dayKey = $key . ':day:' . floor($now / 86400);
        
        $minuteCount = $this->redis->incr($minuteKey);
        $hourCount = $this->redis->incr($hourKey);
        $dayCount = $this->redis->incr($dayKey);
        
        // Set expiry on first increment
        if ($minuteCount == 1) $this->redis->expire($minuteKey, 60);
        if ($hourCount == 1) $this->redis->expire($hourKey, 3600);
        if ($dayCount == 1) $this->redis->expire($dayKey, 86400);
        
        // Check limits
        if ($minuteCount > $this->limits['per_minute']) {
            $this->redis->setex($key . ':blocked', 60, $now + 60);
            return [
                'allowed' => false,
                'reason' => 'Too many requests per minute',
                'limit' => $this->limits['per_minute'],
                'retry_after' => 60
            ];
        }
        
        if ($hourCount > $this->limits['per_hour']) {
            $this->redis->setex($key . ':blocked', 3600, $now + 3600);
            return [
                'allowed' => false,
                'reason' => 'Too many requests per hour',
                'limit' => $this->limits['per_hour'],
                'retry_after' => 3600
            ];
        }
        
        if ($dayCount > $this->limits['per_day']) {
            $this->redis->setex($key . ':blocked', 86400, $now + 86400);
            return [
                'allowed' => false,
                'reason' => 'Too many requests per day',
                'limit' => $this->limits['per_day'],
                'retry_after' => 86400
            ];
        }
        
        return [
            'allowed' => true,
            'remaining_minute' => $this->limits['per_minute'] - $minuteCount,
            'remaining_hour' => $this->limits['per_hour'] - $hourCount,
            'remaining_day' => $this->limits['per_day'] - $dayCount
        ];
    }
}
