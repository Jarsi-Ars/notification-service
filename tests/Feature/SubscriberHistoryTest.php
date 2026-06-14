<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\NotificationMessage;
use App\Models\Subscriber;
use Database\Seeders\NotificationHistorySeeder;
use Database\Seeders\SubscriberSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Tests\TestCase;

final class SubscriberHistoryTest extends TestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SubscriberSeeder::class);
    }

    public function test_returns_history_for_existing_subscriber(): void
    {
        $this->seed(NotificationHistorySeeder::class);

        $subscriber = Subscriber::first();
        $count = NotificationMessage::where('subscriber_id', $subscriber->id)->count();

        $response = $this->getJson("/api/subscribers/{$subscriber->id}/notifications");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'request_id', 'channel', 'body', 'priority', 'status', 'created_at', 'updated_at']],
            ]);

        $this->assertCount($count, $response->json('data'));
    }

    public function test_does_not_include_other_subscribers_messages(): void
    {
        $this->seed(NotificationHistorySeeder::class);

        $target = Subscriber::first();
        $other  = Subscriber::where('id', '!=', $target->id)->first();

        $response = $this->getJson("/api/subscribers/{$target->id}/notifications");

        $response->assertOk();

        $ids = array_column($response->json('data'), 'id');
        $otherIds = NotificationMessage::where('subscriber_id', $other->id)->pluck('id')->all();

        foreach ($otherIds as $otherId) {
            $this->assertNotContains($otherId, $ids);
        }
    }

    public function test_subscriber_without_messages_returns_empty_data(): void
    {
        $subscriber = Subscriber::first();

        $response = $this->getJson("/api/subscribers/{$subscriber->id}/notifications");

        $response->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_nonexistent_subscriber_returns_404(): void
    {
        $response = $this->getJson('/api/subscribers/999999/notifications');

        $response->assertNotFound();
    }
}
