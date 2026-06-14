<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\SubscriberSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationDeliveryTest extends TestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SubscriberSeeder::class);
        Redis::connection()->flushdb();
    }

    public function test_deliver_me_results_in_delivered_status(): void
    {
        $this->withHeader('Idempotency-Key', (string) Str::uuid())
            ->postJson('/api/notifications', [
                'channel'        => 'sms',
                'priority'       => 'transactional',
                'body'           => 'DELIVER_ME test',
                'subscriber_ids' => [1, 2],
            ])->assertStatus(202);

        $this->assertDatabaseMissing('notification_messages', ['status' => 'queued']);
        $this->assertDatabaseHas('notification_messages', ['status' => 'delivered']);
        $this->assertDatabaseCount('notification_messages', 2);
        $this->assertDatabaseMissing('notification_messages', ['status' => 'failed']);
    }

    public function test_fail_me_results_in_failed_status(): void
    {
        $this->withHeader('Idempotency-Key', (string) Str::uuid())
            ->postJson('/api/notifications', [
                'channel'        => 'email',
                'priority'       => 'marketing',
                'body'           => 'FAIL_ME test',
                'subscriber_ids' => [1, 2],
            ])->assertStatus(202);

        $this->assertDatabaseMissing('notification_messages', ['status' => 'queued']);
        $this->assertDatabaseHas('notification_messages', ['status' => 'failed']);
        $this->assertDatabaseCount('notification_messages', 2);
        $this->assertDatabaseMissing('notification_messages', ['status' => 'delivered']);
    }
}
