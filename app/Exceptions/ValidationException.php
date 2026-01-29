<?php
namespace App\Exceptions;

class ValidationException extends FortressException {
    protected $statusCode = 422;
    protected $errors;
    
    public function __construct($errors, $message = "Validation failed") {
        parent::__construct($message);
        $this->errors = $errors;
    }
    
    public function getErrors() {
        return $this->errors;
    }
}
