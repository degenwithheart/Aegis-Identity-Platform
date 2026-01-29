<?php
namespace App\Core\AIDefense;

class Honeypot {
    protected $traps = [];
    
    public function __construct() {
        // Define invisible form fields that humans won't fill
        $this->traps = [
            'website' => '',
            'url' => '',
            'phone_number' => '',
            'company' => '',
            'confirm_email' => ''
        ];
    }

    public function generateFields() {
        $html = '';
        foreach ($this->traps as $name => $value) {
            // Hidden via CSS, not HTML hidden attribute (bots check for that)
            $html .= '<div style="position:absolute;left:-9999px;opacity:0;pointer-events:none;" aria-hidden="true" tabindex="-1">';
            $html .= '<label for="' . $name . '">Leave this field blank</label>';
            $html .= '<input type="text" name="' . $name . '" id="' . $name . '" value="" autocomplete="off" />';
            $html .= '</div>';
        }
        return $html;
    }

    public function check($postData) {
        foreach ($this->traps as $field => $expectedValue) {
            if (isset($postData[$field]) && !empty($postData[$field])) {
                $this->logTrap($field, $postData[$field]);
                return [
                    'is_bot' => true,
                    'reason' => 'Honeypot field filled',
                    'field' => $field
                ];
            }
        }
        
        return ['is_bot' => false];
    }

    protected function logTrap($field, $value) {
        $logFile = __DIR__ . '/../../../storage/honeypot/traps.log';
        $entry = sprintf(
            "[%s] IP: %s | Field: %s | Value: %s | UA: %s\n",
            date('Y-m-d H:i:s'),
            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            $field,
            $value,
            $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        );
        file_put_contents($logFile, $entry, FILE_APPEND);
    }
}
