<?php

declare(strict_types=1);

namespace App\Core;

final class Validator
{
    /** @var array<string, string> */
    private array $errors = [];

    /**
     * Validate an associative data array against field rules.
     * Rules format: ['field' => 'required|email|max:150']
     */
    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $ruleList = is_array($ruleString) ? $ruleString : explode('|', $ruleString);
            $value = $data[$field] ?? null;
            $strVal = is_string($value) ? trim($value) : (is_numeric($value) ? (string) $value : '');

            foreach ($ruleList as $rule) {
                if ($rule === 'required') {
                    if ($strVal === '' && !is_array($value)) {
                        $this->addError($field, 'This field is required.');
                        break;
                    }
                    continue;
                }

                if ($strVal === '') {
                    continue;
                }

                if ($rule === 'email' && filter_var($strVal, FILTER_VALIDATE_EMAIL) === false) {
                    $this->addError($field, 'Please enter a valid email address.');
                    break;
                }

                if ($rule === 'phone') {
                    $digits = preg_replace('/\D+/', '', $strVal) ?? '';
                    if (strlen($digits) < 10 || strlen($digits) > 13) {
                        $this->addError($field, 'Please enter a valid 10-digit phone number.');
                        break;
                    }
                }

                if ($rule === 'numeric' && !is_numeric($strVal)) {
                    $this->addError($field, 'This field must be a number.');
                    break;
                }

                if (str_starts_with($rule, 'min:')) {
                    $min = (int) substr($rule, 4);
                    if (mb_strlen($strVal) < $min) {
                        $this->addError($field, "Must be at least {$min} characters.");
                        break;
                    }
                }

                if (str_starts_with($rule, 'max:')) {
                    $max = (int) substr($rule, 4);
                    if (mb_strlen($strVal) > $max) {
                        $this->addError($field, "Must not exceed {$max} characters.");
                        break;
                    }
                }

                if (str_starts_with($rule, 'in:')) {
                    $allowed = explode(',', substr($rule, 3));
                    if (!in_array($strVal, $allowed, true)) {
                        $this->addError($field, 'Please select a valid option.');
                        break;
                    }
                }
            }
        }

        return $this->errors === [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }

    private function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }
}
