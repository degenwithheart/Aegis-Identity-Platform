<?php
namespace App\Exceptions;

class AuthenticationException extends FortressException {
    protected $statusCode = 401;
    
    public function __construct($message = "Authentication required") {
        parent::__construct($message);
    }
}
