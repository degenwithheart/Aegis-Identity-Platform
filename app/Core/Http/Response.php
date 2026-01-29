<?php
namespace App\Core\Http;

/**
 * HTTP Response Handler
 */
class Response {
    protected $content;
    protected $statusCode;
    protected $headers = [];
    
    public function __construct($content = '', $statusCode = 200) {
        $this->content = $content;
        $this->statusCode = $statusCode;
    }
    
    public function setContent($content) {
        $this->content = $content;
        return $this;
    }
    
    public function setStatusCode($code) {
        $this->statusCode = $code;
        return $this;
    }
    
    public function setHeader($name, $value) {
        $this->headers[$name] = $value;
        return $this;
    }
    
    public function json($data, $statusCode = 200) {
        $this->statusCode = $statusCode;
        $this->headers['Content-Type'] = 'application/json';
        $this->content = json_encode($data);
        return $this;
    }
    
    public function send() {
        http_response_code($this->statusCode);
        
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }
        
        echo $this->content;
    }
}
