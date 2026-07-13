<?php

declare(strict_types=1);

namespace Helpers;

class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function required(string $field, string $message = ''): self
    {
        if (empty($this->data[$field]) && $this->data[$field] !== '0') {
            $this->errors[$field] = $message ?: ucfirst(str_replace('_', ' ', $field)) . ' is required.';
        }
        return $this;
    }

    public function email(string $field, string $message = ''): self
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message ?: 'Invalid email address.';
        }
        return $this;
    }

    public function min(string $field, int $min, string $message = ''): self
    {
        if (!empty($this->data[$field]) && strlen($this->data[$field]) < $min) {
            $this->errors[$field] = $message ?: ucfirst(str_replace('_', ' ', $field)) . " must be at least {$min} characters.";
        }
        return $this;
    }

    public function max(string $field, int $max, string $message = ''): self
    {
        if (!empty($this->data[$field]) && strlen($this->data[$field]) > $max) {
            $this->errors[$field] = $message ?: ucfirst(str_replace('_', ' ', $field)) . " must not exceed {$max} characters.";
        }
        return $this;
    }

    public function numeric(string $field, string $message = ''): self
    {
        if (!empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = $message ?: ucfirst(str_replace('_', ' ', $field)) . ' must be a number.';
        }
        return $this;
    }

    public function date(string $field, string $message = ''): self
    {
        if (!empty($this->data[$field])) {
            $d = \DateTime::createFromFormat('Y-m-d', $this->data[$field]);
            if (!$d || $d->format('Y-m-d') !== $this->data[$field]) {
                $this->errors[$field] = $message ?: 'Invalid date format.';
            }
        }
        return $this;
    }

    public function match(string $field, string $matchField, string $message = ''): self
    {
        if (($this->data[$field] ?? '') !== ($this->data[$matchField] ?? '')) {
            $this->errors[$field] = $message ?: 'Fields do not match.';
        }
        return $this;
    }

    public function unique(string $field, string $table, string $column, ?int $exceptId = null, string $message = ''): self
    {
        if (!empty($this->data[$field])) {
            $db = \Config\Database::getConnection();
            $sql = "SELECT id FROM {$table} WHERE {$column} = :value";
            $params = ['value' => $this->data[$field]];
            if ($exceptId) {
                $sql .= ' AND id != :id';
                $params['id'] = $exceptId;
            }
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            if ($stmt->fetch()) {
                $this->errors[$field] = $message ?: ucfirst(str_replace('_', ' ', $field)) . ' already exists.';
            }
        }
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return $this->errors[array_key_first($this->errors)] ?? null;
    }
}
