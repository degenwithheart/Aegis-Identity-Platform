<?php
namespace App\Core\RateLimiting;

use App\Core\AIDefense\RateLimiter;
use App\Exceptions\RateLimitException;

/**
 * Rate Limit Middleware
 * Can be applied to specific routes
 */
class RateLimitMiddleware {
    protected $limiter;
    
    public function __construct() {
        $this->limiter = new RateLimiter();
    }
    
    public function handle($identifier = null) {
        if ($identifier === null) {
            $identifier = $this->getDefaultIdentifier();
        }
        
        $result = $this->limiter->check($identifier);
        
        if (!$result['allowed']) {
            throw new RateLimitException(
                $result['retry_after'],
                $result['reason']
            );
        }
        
        return true;
    }
    
    protected function getDefaultIdentifier() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        return hash('sha256', $ip . $ua);
    }
}
