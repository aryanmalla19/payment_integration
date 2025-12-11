<?php

declare(strict_types=1);

namespace App\Contracts;

class BasePaymentVerifyResponse
{
    public ?string $status;

    public function __construct(public ?array $data = null)
    {
        $this->status = strtolower($data['status'] ?? '');
    }

    public function isSuccess(): bool
    {
        return $this->status === 'completed';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isFailed(): bool
    {
        return ! $this->isSuccess();
    }

    public function toArray(): array
    {
        return $this->data ?? [];
    }

    public function toJson(): string
    {
        return json_encode($this->data ?? []);
    }

    public function __toString(): string
    {
        return $this->toJson();
    }
}
