<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\SubscriberSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DispatchNotificationTest extends TestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        $this->seed(SubscriberSeeder::class);
        Redis::connection()->flushdb();
    }

    public static function validPayloads(): array
    {
        return [
            'sms transactional' => [[
                'channel'        => 'sms',
                'priority'       => 'transactional',
                'body'           => 'Тест',
                'subscriber_ids' => [1, 2],
            ]],
            'email marketing' => [[
                'channel'        => 'email',
                'priority'       => 'marketing',
                'body'           => 'Тест',
                'subscriber_ids' => [1],
            ]],
            'email transactional' => [[
                'channel'        => 'email',
                'priority'       => 'transactional',
                'body'           => 'Тест',
                'subscriber_ids' => [1, 2, 3],
            ]],
            'sms marketing' => [[
                'channel'        => 'sms',
                'priority'       => 'marketing',
                'body'           => 'Тест',
                'subscriber_ids' => [1],
            ]],
        ];
    }

    #[DataProvider('validPayloads')]
    public function test_valid_request_returns_202_and_persists(array $payload): void
    {
        $subscriberCount = count($payload['subscriber_ids']);

        $response = $this->withHeader('Idempotency-Key', (string) Str::uuid())
            ->postJson('/api/notifications', $payload);

        $response->assertStatus(202)
            ->assertJsonStructure(['request_id', 'status', 'messages'])
            ->assertJsonFragment(['status' => 'queued', 'messages' => $subscriberCount]);

        $requestId = $response->json('request_id');

        $this->assertDatabaseCount('notification_requests', 1);
        $this->assertDatabaseCount('notification_messages', $subscriberCount);
        $this->assertDatabaseHas('notification_messages', [
            'notification_request_id' => $requestId,
            'status'                  => 'queued',
        ]);
    }

    public static function invalidPayloads(): array
    {
        return [
            'channel invalid' => [
                [
                    'channel'        => 'telegram',
                    'priority'       => 'transactional',
                    'body'           => 'hi',
                    'subscriber_ids' => [1],
                ], 'channel',
            ],
            'channel missing' => [
                [
                    'priority'       => 'transactional',
                    'body'           => 'hi',
                    'subscriber_ids' => [1],
                ], 'channel',
            ],
            'priority invalid' => [
                [
                    'channel'        => 'sms',
                    'priority'       => 'urgent',
                    'body'           => 'hi',
                    'subscriber_ids' => [1],
                ], 'priority',
            ],
            'priority missing' => [
                [
                    'channel'        => 'sms',
                    'body'           => 'hi',
                    'subscriber_ids' => [1],
                ], 'priority',
            ],
            'body empty' => [
                [
                    'channel'        => 'sms',
                    'priority'       => 'transactional',
                    'body'           => '',
                    'subscriber_ids' => [1],
                ], 'body',
            ],
            'body missing' => [
                [
                    'channel'        => 'sms',
                    'priority'       => 'transactional',
                    'subscriber_ids' => [1],
                ], 'body',
            ],
            'subscriber_ids empty array' => [
                [
                    'channel'        => 'sms',
                    'priority'       => 'transactional',
                    'body'           => 'hi',
                    'subscriber_ids' => [],
                ], 'subscriber_ids',
            ],
            'subscriber_ids missing' => [
                [
                    'channel'   => 'sms',
                    'priority'  => 'transactional',
                    'body'      => 'hi',
                ], 'subscriber_ids',
            ],
            'subscriber_ids nonexistent id' => [
                [
                    'channel'        => 'sms',
                    'priority'       => 'transactional',
                    'body'           => 'hi',
                    'subscriber_ids' => [999999],
                ], 'subscriber_ids.0',
            ],
        ];
    }

    #[DataProvider('invalidPayloads')]
    public function test_invalid_request_returns_422(array $payload, string $errorField): void
    {
        $this->withHeader('Idempotency-Key', (string) Str::uuid())
            ->postJson('/api/notifications', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors([$errorField]);
    }

    public function test_missing_idempotency_key_returns_400(): void
    {
        $this->postJson('/api/notifications', [
            'channel'        => 'sms',
            'priority'       => 'transactional',
            'body'           => 'hi',
            'subscriber_ids' => [1],
        ])->assertStatus(400)
            ->assertJsonFragment(['message' => 'Idempotency-Key header is required']);
    }

    public function test_duplicate_key_replays_same_response(): void
    {
        $payload = [
            'channel'        => 'sms',
            'priority'       => 'transactional',
            'body'           => 'test idempotency',
            'subscriber_ids' => [1, 2],
        ];
        $idempotencyKey = (string) Str::uuid();

        $first = $this->withHeader('Idempotency-Key', $idempotencyKey)
            ->postJson('/api/notifications', $payload);

        $first->assertStatus(202);
        $requestId = $first->json('request_id');

        $second = $this->withHeader('Idempotency-Key', $idempotencyKey)
            ->postJson('/api/notifications', $payload);

        $second->assertStatus(202)
            ->assertJsonFragment(['request_id' => $requestId])
            ->assertHeader('Idempotency-Replayed', 'true');

        $this->assertDatabaseCount('notification_requests', 1);
        $this->assertDatabaseCount('notification_messages', 2);
    }
}
