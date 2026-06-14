<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendNotificationJob;
use Database\Seeders\SubscriberSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Tests\TestCase;

class DispatchPriorityQueueTest extends TestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SubscriberSeeder::class);
        Redis::connection()->flushdb();
    }

    public function test_transactional_jobs_pushed_to_correct_queue(): void
    {
        Queue::fake();

        $this->withHeader('Idempotency-Key', (string) Str::uuid())
            ->postJson('/api/notifications', [
                'channel'        => 'sms',
                'priority'       => 'transactional',
                'body'           => 'transactional body',
                'subscriber_ids' => [1, 2],
            ])->assertStatus(202);

        Queue::assertPushed(SendNotificationJob::class, 2);
        Queue::assertPushedOn('notifications-transactional', SendNotificationJob::class);

        $this->assertDatabaseCount('notification_messages', 2);
    }

    public function test_marketing_jobs_pushed_to_correct_queue(): void
    {
        Queue::fake();

        $this->withHeader('Idempotency-Key', (string) Str::uuid())
            ->postJson('/api/notifications', [
                'channel'        => 'email',
                'priority'       => 'marketing',
                'body'           => 'marketing body',
                'subscriber_ids' => [1, 2, 3],
            ])->assertStatus(202);

        Queue::assertPushed(SendNotificationJob::class, 3);
        Queue::assertPushedOn('notifications-marketing', SendNotificationJob::class);

        $this->assertDatabaseCount('notification_messages', 3);
    }
}
