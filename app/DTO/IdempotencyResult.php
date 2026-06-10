<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\IdempotencyState;

final readonly class IdempotencyResult
{
    private function __construct(
        public IdempotencyState $state,
        public ?int $status = null,
        public ?string $body = null,
    ) { }

    public static function acquired(): self
    {
        return new self(IdempotencyState::Acquired);
    }

    public static function inProgress(): self
    {
        return new self(IdempotencyState::InProgress);
    }

    public static function mismatch(): self
    {
        return new self(IdempotencyState::Mismatch);
    }

    public static function completed(int $status, string $body): self
    {
        return new self(IdempotencyState::Completed, $status, $body);
    }
}
