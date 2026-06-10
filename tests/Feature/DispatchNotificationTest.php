<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\SubscriberSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DispatchNotificationTest extends TestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SubscriberSeeder::class);
    }

    public static function validPayloads(): array
    {
        return [
            'sms transactional' => [[
                'channel' => 'sms',
                'priority' => 'transactional',
                'body' => 'Тест',
                'subscriber_ids' => [1, 2]
            ]],
            'email marketing' => [[
                'channel' => 'email',
                'priority' => 'marketing',
                'body' => 'Тест',
                'subscriber_ids' => [1]
            ]],
            'email transactional' => [[
                'channel' => 'email',
                'priority' => 'transactional',
                'body' => 'Тест',
                'subscriber_ids' => [1, 2, 3]
            ]],
            'sms marketing' => [[
                'channel' => 'sms',
                'priority' => 'marketing',
                'body' => 'Тест',
                'subscriber_ids' => [1]
            ]],
        ];
    }

    #[DataProvider('validPayloads')]
    public function test_valid_request_returns_200(array $payload): void
    {
        $this->postJson('/api/notifications', $payload)
            ->assertStatus(200);
    }

    public static function invalidPayloads(): array
    {
        return [
            'channel invalid' => [
                [
                    'channel' => 'telegram',
                    'priority' => 'transactional',
                    'body' => 'hi',
                    'subscriber_ids' => [1]
                ], 'channel'
            ],
            'channel missing' => [
                [
                    'priority' => 'transactional',
                    'body' => 'hi',
                    'subscriber_ids' => [1]
                ], 'channel'
            ],
            'priority invalid' => [
                [
                    'channel' => 'sms',
                    'priority' => 'urgent',
                    'body' => 'hi',
                    'subscriber_ids' => [1]
                ], 'priority'
            ],
            'priority missing' => [
                [
                    'channel' => 'sms',
                    'body' => 'hi',
                    'subscriber_ids' => [1]
                ], 'priority'
            ],
            'body empty' => [
                [
                    'channel' => 'sms',
                    'priority' => 'transactional',
                    'body' => '',
                    'subscriber_ids' => [1]
                ], 'body'
            ],
            'body missing' => [
                [
                    'channel' => 'sms',
                    'priority' => 'transactional',
                    'subscriber_ids' => [1]
                ], 'body'
            ],
            'subscriber_ids empty array' => [
                [
                    'channel' => 'sms',
                    'priority' => 'transactional',
                    'body' => 'hi',
                    'subscriber_ids' => []
                ], 'subscriber_ids'
            ],
            'subscriber_ids missing' => [
                [
                    'channel' => 'sms',
                    'priority' => 'transactional',
                    'body' => 'hi'
                ], 'subscriber_ids'
            ],
            'subscriber_ids nonexistent id' => [
                [
                    'channel' => 'sms',
                    'priority' => 'transactional',
                    'body' => 'hi',
                    'subscriber_ids' => [999999]
                ], 'subscriber_ids.0'
            ]
        ];
    }

    #[DataProvider('invalidPayloads')]
    public function test_invalid_request_returns_422(array $payload, string $errorField): void
    {
        $this->postJson('/api/notifications', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors([$errorField]);
    }
}
