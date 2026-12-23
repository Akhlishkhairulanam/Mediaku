<?php

namespace App\Services;

class ApiResponse
{
    public function __construct(
        public readonly bool $ok,
        public readonly int $status,
        public readonly mixed $data,
        public readonly array $raw,
        public readonly string $message,
        public readonly array $errors = [],
        public readonly bool $isConnectionError = false,
    ) {}

    public function isAuthError(): bool
    {
        return $this->status === 401;
    }

    public function isForbidden(): bool
    {
        return $this->status === 403;
    }

    public function isNotFound(): bool
    {
        return $this->status === 404;
    }

    public function isConflict(): bool
    {
        return $this->status === 409;
    }

    public function isValidationError(): bool
    {
        return $this->status === 422;
    }

    public function toArray(): array
    {
        return [
            'ok' => $this->ok,
            'status' => $this->status,
            'message' => $this->message,
            'data' => $this->data,
            'errors' => $this->errors,
            'is_connection_error' => $this->isConnectionError,
        ];
    }
}

