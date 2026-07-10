<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Minimal rule-based validator.
 *
 * $validator = new Validator();
 * $valid = $validator->validate($data, [
 *     'email'    => 'required|email',
 *     'password' => 'required|min:8|confirmed',
 * ]);
 * $validator->errors(); // ['email' => 'The email field is required.', ...]
 */
class Validator
{
    /** @var array<string, string> */
    private array $errors = [];

    public function validate(array $data, array $rules): bool
    {
        foreach ($rules as $field => $ruleString) {
            foreach (explode('|', $ruleString) as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);
                $this->apply($name, $param, $field, $data);
            }
        }

        return $this->passes();
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }

    public function addError(string $field, string $message): void
    {
        // keep the first error per field
        $this->errors[$field] ??= $message;
    }

    private function apply(string $rule, ?string $param, string $field, array $data): void
    {
        $value = $data[$field] ?? null;
        $isBlank = $value === null || $value === '';

        // every rule except "required" passes on blank values
        if ($isBlank && $rule !== 'required' && $rule !== 'confirmed') {
            return;
        }

        match ($rule) {
            'required' => $isBlank
                && $this->addError($field, "The {$field} field is required."),
            'email' => !filter_var($value, FILTER_VALIDATE_EMAIL)
                && $this->addError($field, "The {$field} field must be a valid email address."),
            'min' => mb_strlen((string) $value) < (int) $param
                && $this->addError($field, "The {$field} field must be at least {$param} characters."),
            'max' => mb_strlen((string) $value) > (int) $param
                && $this->addError($field, "The {$field} field must not exceed {$param} characters."),
            'confirmed' => $value !== ($data[$field . '_confirmation'] ?? null)
                && $this->addError($field . '_confirmation', "The {$field} confirmation does not match."),
            default => throw new \InvalidArgumentException("Unknown validation rule [{$rule}]."),
        };
    }
}
