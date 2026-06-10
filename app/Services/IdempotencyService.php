<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\IdempotencyResult;
use Illuminate\Support\Facades\Redis;

final class IdempotencyService
{
    // Короткий лок на время обработки: если воркер умер - ключ освободится
    private const LOCK_TTL = 60;

    private const CACHE_TTL = 60 * 60 * 24;

    private const STATE_PROCESSING = 'processing';
    private const STATE_COMPLETED = 'completed';

    public function reserve(string $key, string $fingerprint): IdempotencyResult
    {
        $redisKey = $this->redisKey($key);
        $payload = json_encode([
            'state'       => self::STATE_PROCESSING,
            'fingerprint' => $fingerprint,
        ]);

        if (Redis::set($redisKey, $payload, 'EX', self::LOCK_TTL, 'NX') !== null) {
            return IdempotencyResult::acquired();
        }

        $stored = Redis::get($redisKey);
        if ($stored === null) {
            return IdempotencyResult::inProgress();
        }

        $data = json_decode($stored, true);

        if ($data['fingerprint'] !== $fingerprint) {
            return IdempotencyResult::mismatch();
        }

        if ($data['state'] === self::STATE_COMPLETED) {
            return IdempotencyResult::completed((int) $data['status'], (string) $data['body']);
        }

        return IdempotencyResult::inProgress();
    }

    public function complete(string $key, string $fingerprint, int $status, string $body): void
    {
        Redis::set($this->redisKey($key), json_encode([
            'state'       => self::STATE_COMPLETED,
            'fingerprint' => $fingerprint,
            'status'      => $status,
            'body'        => $body,
        ]), 'EX', self::CACHE_TTL);
    }

    public function release(string $key): void
    {
        Redis::del($this->redisKey($key));
    }

    private function redisKey(string $key): string
    {
        return 'idempotency:' . $key;
    }
}
