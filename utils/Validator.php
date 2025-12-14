<?php

class Validator implements ValidationInterface {
    private $errors = [];
    private $rules = [];

    public function setRules(array $rules) {
        $this->rules = $rules;
        return $this;
    }

    public function validate(array $data): bool {
        $this->errors = [];

        foreach ($this->rules as $field => $ruleSet) {
            $rules = explode('|', $ruleSet);
            $value = $data[$field] ?? null;

            foreach ($rules as $rule) {
                $this->applyRule($field, $value, $rule, $data);
            }
        }

        return empty($this->errors);
    }

    private function applyRule($field, $value, $rule, $data) {
        if ($rule === 'required' && empty($value)) {
            $this->errors[$field][] = ucfirst($field) . " wajib diisi";
        }

        if (strpos($rule, 'min:') === 0 && !empty($value)) {
            $min = (int)substr($rule, 4);
            if (strlen($value) < $min) {
                $this->errors[$field][] = ucfirst($field) . " minimal {$min} karakter";
            }
        }

        if (strpos($rule, 'max:') === 0 && !empty($value)) {
            $max = (int)substr($rule, 4);
            if (strlen($value) > $max) {
                $this->errors[$field][] = ucfirst($field) . " maksimal {$max} karakter";
            }
        }

        if ($rule === 'numeric' && !empty($value) && !is_numeric($value)) {
            $this->errors[$field][] = ucfirst($field) . " harus berupa angka";
        }

        if ($rule === 'email' && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = ucfirst($field) . " harus berupa email valid";
        }
    }

    public function getErrors(): array {
        return $this->errors;
    }

    public function getFirstError($field) {
        return $this->errors[$field][0] ?? null;
    }
}
