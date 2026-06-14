<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\SubscriberSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Tests\TestCase;

class IdempotencyTest extends TestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        $this->seed(SubscriberSeeder::class);
        Redis::connection()->flushdb();
    }

    private function validPayload(string $body = 'test'): array
    {
        return [
            'channel'        => 'sms',
            'priority'       => 'transactional',
            'body'           => $body,
            'subscriber_ids' => [1, 2],
        ];
    }

    public function test_validation_error_does_not_poison_key(): void
    {
        $key = (string) Str::uuid();

        $invalid = $this->validPayload();
        unset($invalid['body']);

        $this->withHeader('Idempotency-Key', $key)
            ->postJson('/api/notifications', $invalid)
            ->assertStatus(422);

        $this->withHeader('Idempotency-Key', $key)
            ->postJson('/api/notifications', $this->validPayload())
            ->assertStatus(202);
    }

    public function test_same_key_different_payload_returns_422(): void
    {
        $key = (string) Str::uuid();

        $this->withHeader('Idempotency-Key', $key)
            ->postJson('/api/notifications', $this->validPayload('Body A'))
            ->assertStatus(202);

        $this->withHeader('Idempotency-Key', $key)
            ->postJson('/api/notifications', $this->validPayload('Body B'))
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'Idempotency-Key reused with a different payload']);
    }

    public function test_in_progress_key_returns_409(): void
    {
        $key = (string) Str::uuid();
        $payload = $this->validPayload();

        Redis::set('idempotency:' . $key, json_encode([
            'state'       => 'processing',
            'fingerprint' => hash('sha256', json_encode($payload)),
        ]), 'EX', 60);

        $this->withHeader('Idempotency-Key', $key)
            ->postJson('/api/notifications', $payload)
            ->assertStatus(409);

        $this->assertDatabaseCount('notification_requests', 0);
    }
}
