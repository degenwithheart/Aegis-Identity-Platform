<?php
namespace App\Exceptions;

class RateLimitException extends FortressException {
    protected $statusCode = 429;
    protected $retryAfter;
    
    public function __construct($retryAfter, $message = "Rate limit exceeded") {
        parent::__construct($message);
        $this->retryAfter = $retryAfter;
    }
    
    public function getRetryAfter() {
        return $this->retryAfter;
    }
}
