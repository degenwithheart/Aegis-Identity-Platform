<?php
namespace App\Core\Validation;

class Validator {
    protected $errors = [];

    public function validate(array $data, array $rules) {
        foreach ($rules as $field => $fieldRules) {
            $rulesArray = explode('|', $fieldRules);
            foreach ($rulesArray as $rule) {
                $this->applyRule($field, $data[$field] ?? null, $rule);
            }
        }
        return empty($this->errors);
    }

    protected function applyRule($field, $value, $rule) {
        if ($rule === 'required' && empty($value)) {
            $this->errors[$field][] = "$field is required.";
        }
        if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = "Invalid email format.";
        }
        if (str_starts_with($rule, 'min:')) {
            $min = (int) explode(':', $rule)[1];
            if (strlen($value) < $min) $this->errors[$field][] = "$field must be at least $min chars.";
        }
    }

    public function getErrors() { return $this->errors; }
}
