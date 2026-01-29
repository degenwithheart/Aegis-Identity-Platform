<?php
namespace App\Core\AIDefense;

class RateLimiter {
    protected $storage;
    protected $limits = [
        'per_minute' => 20,
        'per_hour' => 500,
        'per_day' => 5000
    ];

    public function __construct() {
        $this->storage = __DIR__ . '/../../../storage/cache/rate_limits.json';
    }

    public function check($identifier) {
        $data = $this->loadData();
        $now = time();
        
        if (!isset($data[$identifier])) {
            $data[$identifier] = [
                'requests' => [],
                'blocked_until' => 0
            ];
        }
        
        // Check if currently blocked
        if ($data[$identifier]['blocked_until'] > $now) {
            $remaining = $data[$identifier]['blocked_until'] - $now;
            return [
                'allowed' => false,
                'reason' => 'Rate limit exceeded',
                'blocked_for' => $remaining,
                'retry_after' => $remaining
            ];
        }
        
        // Clean old requests
        $data[$identifier]['requests'] = array_filter(
            $data[$identifier]['requests'],
            fn($time) => $time > ($now - 86400)
        );
        
        // Check limits
        $requestsLastMinute = count(array_filter(
            $data[$identifier]['requests'],
            fn($time) => $time > ($now - 60)
        ));
        
        $requestsLastHour = count(array_filter(
            $data[$identifier]['requests'],
            fn($time) => $time > ($now - 3600)
        ));
        
        if ($requestsLastMinute >= $this->limits['per_minute']) {
            $data[$identifier]['blocked_until'] = $now + 60;
            $this->saveData($data);
            return [
                'allowed' => false,
                'reason' => 'Too many requests per minute',
                'limit' => $this->limits['per_minute'],
                'retry_after' => 60
            ];
        }
        
        if ($requestsLastHour >= $this->limits['per_hour']) {
            $data[$identifier]['blocked_until'] = $now + 3600;
            $this->saveData($data);
            return [
                'allowed' => false,
                'reason' => 'Too many requests per hour',
                'limit' => $this->limits['per_hour'],
                'retry_after' => 3600
            ];
        }
        
        // Record request
        $data[$identifier]['requests'][] = $now;
        $this->saveData($data);
        
        return [
            'allowed' => true,
            'remaining_minute' => $this->limits['per_minute'] - $requestsLastMinute - 1,
            'remaining_hour' => $this->limits['per_hour'] - $requestsLastHour - 1
        ];
    }

    protected function loadData() {
        if (!file_exists($this->storage)) {
            return [];
        }
        return json_decode(file_get_contents($this->storage), true) ?? [];
    }

    protected function saveData($data) {
        file_put_contents($this->storage, json_encode($data));
    }
}
